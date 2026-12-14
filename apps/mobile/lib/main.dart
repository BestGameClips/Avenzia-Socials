import 'dart:async';
import 'dart:io';
import 'dart:math';

import 'package:flutter/material.dart';

import 'api.dart';
import 'tokens.dart';

void main() => runApp(const AvenziaApp());

const themeLabels = {
  'dark': 'Sombre',
  'light': 'Clair',
  'amoled': 'AMOLED',
  'system': 'Automatique',
  'glass': 'Glass',
};

class AvenziaApp extends StatefulWidget {
  const AvenziaApp({super.key});

  @override
  State<AvenziaApp> createState() => _AvenziaAppState();
}

class _AvenziaAppState extends State<AvenziaApp> with WidgetsBindingObserver {
  AvenziaApi? api;
  Json? instance;
  Json? profile;
  bool register = false;
  bool busy = false;
  bool foreground = true;
  String? error;
  int tab = 0;
  List<Json> friends = [];
  List<Json> conversations = [];
  List<Json> communities = [];
  Timer? listTimer;
  int listFailures = 0;

  final address = TextEditingController();
  final email = TextEditingController();
  final password = TextEditingController();
  final displayName = TextEditingController();
  final username = TextEditingController();
  final form = GlobalKey<FormState>();

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    api?.close();
    listTimer?.cancel();
    for (final control in [address, email, password, displayName, username]) {
      control.dispose();
    }
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    foreground = state == AppLifecycleState.resumed;
    scheduleLists();
  }

  Future<void> run(Future<void> Function() task) async {
    if (busy) return;
    setState(() {
      busy = true;
      error = null;
    });
    try {
      await task();
    } catch (issue) {
      if (mounted) setState(() => error = issue.toString());
    } finally {
      if (mounted) setState(() => busy = false);
    }
  }

  Future<void> choose() async {
    final client = AvenziaApi(address.text);
    try {
      final discovered = await client.discover();
      if (discovered['api_version'] != '1') {
        throw const ApiFailure('Version de l’API incompatible.');
      }
      if (!mounted) {
        client.close();
        return;
      }
      api?.close();
      setState(() {
        api = client;
        instance = discovered;
      });
    } catch (_) {
      client.close();
      rethrow;
    }
  }

  Future<void> authenticate() async {
    final client = api!;
    final result = await client.request(
      '/auth/${register ? 'register' : 'login'}',
      method: 'POST',
      body: {
        'email': email.text.trim(),
        'password': password.text,
        'device': 'Avenzia ${Platform.isIOS ? 'iOS' : 'Android'}',
        if (register) 'name': displayName.text.trim(),
        if (register) 'username': username.text.trim(),
      },
    );
    client.token = result['token'] as String;
    password.clear();
    if (!mounted) return;
    setState(() {
      profile = result['user'] as Json;
      tab = 0;
      friends = [];
      conversations = [];
      communities = [];
    });
    await refreshLists();
    scheduleLists();
  }

  Future<void> refreshLists() async {
    final client = api;
    final userId = profile?['id'];
    if (client == null || userId == null) return;
    final results = await Future.wait([
      client.request('/conversations'),
      client.request('/friends'),
      client.request('/communities'),
    ]);
    if (!mounted || client != api || userId != profile?['id']) return;
    setState(() {
      conversations = rows(results[0]);
      friends = rows(results[1]);
      communities = rows(results[2]);
    });
  }

  void scheduleLists() {
    listTimer?.cancel();
    if (!foreground || profile == null) return;
    final seconds = min(60, 20 * (1 << listFailures));
    listTimer = Timer(
      Duration(
        seconds: seconds,
        milliseconds: listFailures > 0 ? Random().nextInt(900) : 0,
      ),
      () async {
        try {
          await refreshLists();
          listFailures = 0;
        } on ApiFailure catch (issue) {
          if (issue.status == 401 && mounted) {
            api?.token = null;
            setState(() {
              profile = null;
              error = 'Session expirée. Connectez-vous de nouveau.';
            });
          }
          listFailures = min(listFailures + 1, 3);
        }
        scheduleLists();
      },
    );
  }

  ThemeData theme(Brightness brightness) {
    final selected = profile?['theme'];
    final dark = brightness == Brightness.dark;
    return ThemeData(
      colorScheme: ColorScheme.fromSeed(
        seedColor: AvenziaColors.primary,
        brightness: brightness,
        surface: dark ? AvenziaColors.surface : null,
      ),
      scaffoldBackgroundColor: dark
          ? selected == 'amoled'
                ? Colors.black
                : selected == 'glass'
                ? const Color(0xff171129)
                : AvenziaColors.background
          : null,
      inputDecorationTheme: const InputDecorationTheme(
        border: OutlineInputBorder(),
      ),
      useMaterial3: true,
    );
  }

  @override
  Widget build(BuildContext context) {
    final mode = switch (profile?['theme']) {
      'light' => ThemeMode.light,
      'system' => ThemeMode.system,
      _ => ThemeMode.dark,
    };
    return MaterialApp(
      title: 'Avenzia Socials',
      debugShowCheckedModeBanner: false,
      theme: theme(Brightness.light),
      darkTheme: theme(Brightness.dark),
      themeMode: mode,
      home: Builder(
        builder: (context) =>
            profile == null ? authScreen(context) : workspace(context),
      ),
    );
  }

  Widget field(
    TextEditingController controller,
    String label, {
    bool secret = false,
    TextInputType? type,
    int minimum = 1,
    int? max,
  }) => TextFormField(
    controller: controller,
    decoration: InputDecoration(labelText: label),
    obscureText: secret,
    keyboardType: type,
    maxLength: max,
    validator: (value) => (value ?? '').trim().length < minimum
        ? 'Champ requis ($minimum caractère(s) minimum).'
        : null,
  );

  Widget authScreen(BuildContext context) {
    final chooseInstance = api == null;
    return Scaffold(
      body: SafeArea(
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.all(24),
            child: ConstrainedBox(
              constraints: const BoxConstraints(maxWidth: 450),
              child: Form(
                key: form,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    const BrandBanner(),
                    const SizedBox(height: 27),
                    Text(
                      chooseInstance
                          ? 'Choisir une instance'
                          : register
                          ? 'Créer un compte'
                          : 'Bon retour !',
                      style: Theme.of(context).textTheme.headlineMedium,
                    ),
                    const SizedBox(height: 17),
                    if (chooseInstance)
                      field(
                        address,
                        AvenziaApi.supportsEmulatorHttp
                            ? 'Adresse de l’instance (HTTPS ou http://10.0.2.2)'
                            : 'Adresse HTTPS de l’instance',
                        type: TextInputType.url,
                      )
                    else ...[
                      if (register) ...[
                        field(displayName, 'Nom affiché', max: 64),
                        field(username, 'Pseudo', minimum: 3, max: 32),
                      ],
                      field(
                        email,
                        'Adresse e-mail',
                        type: TextInputType.emailAddress,
                      ),
                      const SizedBox(height: 12),
                      field(
                        password,
                        'Mot de passe',
                        secret: true,
                        minimum: register ? 12 : 1,
                      ),
                    ],
                    if (error != null) ErrorText(error!),
                    const SizedBox(height: 14),
                    FilledButton(
                      onPressed: busy
                          ? null
                          : () {
                              if (form.currentState!.validate()) {
                                run(chooseInstance ? choose : authenticate);
                              }
                            },
                      child: Text(
                        chooseInstance
                            ? 'Continuer'
                            : register
                            ? 'Créer mon compte'
                            : 'Se connecter',
                      ),
                    ),
                    if (!chooseInstance) ...[
                      if (instance?['registration_enabled'] == true)
                        TextButton(
                          onPressed: busy
                              ? null
                              : () => setState(() {
                                  register = !register;
                                  error = null;
                                }),
                          child: Text(
                            register
                                ? 'J’ai déjà un compte'
                                : 'Créer un compte',
                          ),
                        ),
                      TextButton(
                        onPressed: busy
                            ? null
                            : () => setState(() {
                                api?.close();
                                api = null;
                                instance = null;
                                error = null;
                                register = false;
                                password.clear();
                              }),
                        child: const Text('Changer d’instance'),
                      ),
                    ],
                  ],
                ),
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget workspace(BuildContext context) {
    final content = switch (tab) {
      1 => friendView(context),
      2 => communityView(context),
      3 => settingsView(context),
      _ => homeView(context),
    };
    return Scaffold(
      appBar: AppBar(
        title: Text((instance?['name'] ?? 'Avenzia Socials').toString()),
      ),
      body: SafeArea(
        child: Center(
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 760),
            child: RefreshIndicator(
              onRefresh: () => run(refreshLists),
              child: ListView(
                physics: const AlwaysScrollableScrollPhysics(),
                padding: const EdgeInsets.all(16),
                children: [if (error != null) ErrorText(error!), ...content],
              ),
            ),
          ),
        ),
      ),
      bottomNavigationBar: NavigationBar(
        selectedIndex: tab,
        onDestinationSelected: (index) {
          setState(() {
            tab = index;
            error = null;
          });
          if (index != 3) run(refreshLists);
        },
        destinations: const [
          NavigationDestination(
            icon: Icon(Icons.chat_bubble_outline),
            label: 'Messages',
          ),
          NavigationDestination(
            icon: Icon(Icons.people_outline),
            label: 'Amis',
          ),
          NavigationDestination(
            icon: Icon(Icons.hub_outlined),
            label: 'Communautés',
          ),
          NavigationDestination(
            icon: Icon(Icons.person_outline),
            label: 'Profil',
          ),
        ],
      ),
    );
  }

  List<Widget> homeView(BuildContext context) => [
    BrandBanner(title: 'Bienvenue, ${profile!['name']}.'),
    const SizedBox(height: 20),
    Text('Messages privés', style: Theme.of(context).textTheme.titleLarge),
    const SizedBox(height: 8),
    if (!conversations.any((row) => row['peer'] != null))
      const Padding(
        padding: EdgeInsets.all(12),
        child: Text('Ajoutez un ami pour commencer une conversation.'),
      ),
    ...conversations
        .where((row) => row['peer'] != null)
        .map((row) => conversationTile(context, row)),
  ];

  List<Widget> friendView(BuildContext context) => [
    FilledButton.icon(
      onPressed: busy
          ? null
          : () async {
              final value = await ask(
                context,
                'Ajouter un ami',
                'Pseudo exact',
              );
              if (value != null) {
                await run(() async {
                  await api!.request(
                    '/friends',
                    method: 'POST',
                    body: {'username': value},
                  );
                  await refreshLists();
                });
              }
            },
      icon: const Icon(Icons.person_add_alt),
      label: const Text('Ajouter un ami'),
    ),
    const SizedBox(height: 10),
    if (friends.isEmpty)
      const ListTile(title: Text('Aucune demande ni amitié.')),
    ...friends.map((data) {
      final user = data['user'] as Json;
      final state = data['state'];
      return Card(
        child: ListTile(
          leading: const CircleAvatar(child: Icon(Icons.person_outline)),
          title: Text(user['name'] as String),
          subtitle: Text(
            '@${user['username']} · ${state == 'accepted'
                ? 'Ami'
                : state == 'incoming'
                ? 'Demande reçue'
                : 'Demande envoyée'}',
          ),
          onTap: state != 'accepted' || busy
              ? null
              : () => run(() async {
                  final row = await api!.request(
                    '/conversations',
                    method: 'POST',
                    body: {'user_id': user['id']},
                  );
                  if (context.mounted) await openConversation(context, row);
                }),
          trailing: PopupMenuButton<String>(
            onSelected: (action) => run(() async {
              final id = user['id'];
              if (action == 'accept') {
                await api!.request('/friends/$id', method: 'PATCH');
              } else if (action == 'block') {
                await api!.request('/blocks/$id', method: 'PUT');
              } else {
                await api!.request('/friends/$id', method: 'DELETE');
              }
              await refreshLists();
            }),
            itemBuilder: (_) => [
              if (state == 'incoming')
                const PopupMenuItem(value: 'accept', child: Text('Accepter')),
              PopupMenuItem(
                value: 'remove',
                child: Text(
                  state == 'accepted'
                      ? 'Retirer'
                      : state == 'incoming'
                      ? 'Refuser'
                      : 'Annuler',
                ),
              ),
              const PopupMenuItem(value: 'block', child: Text('Bloquer')),
            ],
          ),
        ),
      );
    }),
  ];

  List<Widget> communityView(BuildContext context) => [
    Wrap(
      spacing: 8,
      children: [
        FilledButton(
          onPressed: busy
              ? null
              : () async {
                  final value = await ask(
                    context,
                    'Créer une communauté',
                    'Nom',
                  );
                  if (value != null) {
                    await run(() async {
                      await api!.request(
                        '/communities',
                        method: 'POST',
                        body: {'name': value},
                      );
                      await refreshLists();
                    });
                  }
                },
          child: const Text('Créer'),
        ),
        OutlinedButton(
          onPressed: busy
              ? null
              : () async {
                  final value = await ask(
                    context,
                    'Rejoindre une communauté',
                    'Code d’invitation',
                  );
                  if (value != null) {
                    await run(() async {
                      await api!.request(
                        '/invites/join',
                        method: 'POST',
                        body: {'code': value},
                      );
                      await refreshLists();
                    });
                  }
                },
          child: const Text('Rejoindre'),
        ),
      ],
    ),
    const SizedBox(height: 12),
    if (communities.isEmpty) const ListTile(title: Text('Aucune communauté.')),
    ...communities.map((community) {
      final id = community['id'];
      final owner = community['owner_id'] == profile!['id'];
      return Card(
        child: ExpansionTile(
          leading: const Icon(Icons.hub_outlined),
          title: Text(community['name'].toString()),
          children: [
            ...conversations
                .where((row) => row['community_id'] == id)
                .map((row) => conversationTile(context, row)),
            if (owner)
              OverflowBar(
                children: [
                  TextButton(
                    onPressed: busy
                        ? null
                        : () => run(() async {
                            final invite = await api!.request(
                              '/communities/$id/invites',
                              method: 'POST',
                            );
                            if (!context.mounted) return;
                            await showDialog<void>(
                              context: context,
                              builder: (context) => AlertDialog(
                                title: const Text('Code valable 24 heures'),
                                content: SelectableText(
                                  invite['code'].toString(),
                                ),
                                actions: [
                                  TextButton(
                                    onPressed: () => Navigator.pop(context),
                                    child: const Text('Fermer'),
                                  ),
                                ],
                              ),
                            );
                          }),
                    child: const Text('Inviter'),
                  ),
                  TextButton(
                    onPressed: busy
                        ? null
                        : () async {
                            final value = await ask(
                              context,
                              'Créer un salon',
                              'Nom',
                            );
                            if (value != null) {
                              await run(() async {
                                await api!.request(
                                  '/communities/$id/channels',
                                  method: 'POST',
                                  body: {'name': value},
                                );
                                await refreshLists();
                              });
                            }
                          },
                    child: const Text('Créer un salon'),
                  ),
                ],
              ),
          ],
        ),
      );
    }),
  ];

  List<Widget> settingsView(BuildContext context) => [
    ListTile(
      leading: const CircleAvatar(child: Icon(Icons.person_outline)),
      title: Text(profile!['name'].toString()),
      subtitle: Text('@${profile!['username']}\n${profile!['email']}'),
    ),
    ListTile(
      title: const Text('Nom affiché'),
      trailing: const Icon(Icons.edit_outlined),
      onTap: busy
          ? null
          : () async {
              final value = await ask(
                context,
                'Nom affiché',
                'Nom',
                initial: profile!['name'].toString(),
              );
              if (value != null) await updateProfile({'name': value});
            },
    ),
    ListTile(
      title: const Text('Biographie'),
      subtitle: Text(profile!['bio'].toString()),
      trailing: const Icon(Icons.edit_outlined),
      onTap: busy
          ? null
          : () async {
              final value = await ask(
                context,
                'Biographie',
                'Biographie',
                initial: profile!['bio'].toString(),
                blank: true,
              );
              if (value != null) await updateProfile({'bio': value});
            },
    ),
    ListTile(
      title: const Text('Thème'),
      trailing: DropdownButton<String>(
        value: profile!['theme'] as String,
        items: themeLabels.entries
            .map(
              (entry) =>
                  DropdownMenuItem(value: entry.key, child: Text(entry.value)),
            )
            .toList(),
        onChanged: busy
            ? null
            : (value) {
                if (value != null) updateProfile({'theme': value});
              },
      ),
    ),
    ListTile(
      title: const Text('Versions'),
      subtitle: Text('CMS ${instance?['instance_version'] ?? ''}'),
      onTap: busy
          ? null
          : () => run(() async {
              final data = await api!.request('/apps/versions');
              if (context.mounted) {
                showAboutDialog(
                  context: context,
                  applicationName: 'Avenzia Socials',
                  applicationVersion:
                      'Client 0.1.0-alpha · CMS ${data['current_instance']}',
                );
              }
            }),
    ),
    OutlinedButton(
      onPressed: busy
          ? null
          : () => run(() async {
              await api!.request('/auth/logout', method: 'POST');
              api!.token = null;
              listTimer?.cancel();
              if (mounted) setState(() => profile = null);
            }),
      child: const Text('Se déconnecter'),
    ),
  ];

  Future<void> updateProfile(Json changes) => run(() async {
    final updated = await api!.request(
      '/users/me',
      method: 'PATCH',
      body: changes,
    );
    if (mounted) setState(() => profile = updated);
  });

  Widget conversationTile(BuildContext context, Json row) => ListTile(
    leading: Icon(row['peer'] == null ? Icons.tag : Icons.chat_bubble_outline),
    title: Text(row['name'].toString()),
    trailing: const Icon(Icons.chevron_right),
    onTap: () => openConversation(context, row),
  );

  Future<void> openConversation(BuildContext context, Json row) =>
      Navigator.of(context).push<void>(
        MaterialPageRoute(
          builder: (_) =>
              ChatScreen(api: api!, row: row, me: profile!['id'] as int),
        ),
      );
}

class BrandBanner extends StatelessWidget {
  const BrandBanner({super.key, this.title = 'Connect. Create. Together.'});
  final String title;

  @override
  Widget build(BuildContext context) => Container(
    padding: const EdgeInsets.all(24),
    decoration: BoxDecoration(
      borderRadius: BorderRadius.circular(20),
      gradient: const LinearGradient(
        colors: [Color(0xff22153e), Color(0xff52288f)],
      ),
      border: Border.all(color: AvenziaColors.accent.withValues(alpha: .3)),
    ),
    child: Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          children: [
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 6),
              decoration: BoxDecoration(
                color: AvenziaColors.primary,
                borderRadius: BorderRadius.circular(10),
              ),
              child: const Text(
                'A',
                style: TextStyle(
                  color: Colors.white,
                  fontWeight: FontWeight.w900,
                  fontSize: 20,
                ),
              ),
            ),
            const SizedBox(width: 8),
            const Text(
              'Avenzia Socials',
              style: TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.w700,
              ),
            ),
          ],
        ),
        const SizedBox(height: 24),
        Text(
          title,
          style: const TextStyle(
            color: Colors.white,
            fontSize: 32,
            fontWeight: FontWeight.w800,
            height: 1.05,
          ),
        ),
      ],
    ),
  );
}

class ErrorText extends StatelessWidget {
  const ErrorText(this.text, {super.key});
  final String text;

  @override
  Widget build(BuildContext context) => Padding(
    padding: const EdgeInsets.symmetric(vertical: 9),
    child: Semantics(
      liveRegion: true,
      child: Text(
        text,
        style: TextStyle(color: Theme.of(context).colorScheme.error),
      ),
    ),
  );
}

Future<String?> ask(
  BuildContext context,
  String title,
  String label, {
  String initial = '',
  bool blank = false,
}) async {
  var value = initial;
  return showDialog<String>(
    context: context,
    builder: (context) => AlertDialog(
      title: Text(title),
      content: TextFormField(
        initialValue: initial,
        autofocus: true,
        decoration: InputDecoration(labelText: label),
        onChanged: (text) => value = text.trim(),
      ),
      actions: [
        TextButton(
          onPressed: () => Navigator.pop(context),
          child: const Text('Annuler'),
        ),
        FilledButton(
          onPressed: () {
            if (blank || value.isNotEmpty) Navigator.pop(context, value);
          },
          child: const Text('Valider'),
        ),
      ],
    ),
  );
}

class ChatScreen extends StatefulWidget {
  const ChatScreen({
    required this.api,
    required this.row,
    required this.me,
    super.key,
  });
  final AvenziaApi api;
  final Json row;
  final int me;

  @override
  State<ChatScreen> createState() => _ChatScreenState();
}

class _ChatScreenState extends State<ChatScreen> with WidgetsBindingObserver {
  final draft = TextEditingController();
  final messages = <int, Json>{};
  Timer? timer;
  int? cursor;
  int? before;
  int errors = 0;
  bool foreground = true;
  bool sending = false;
  bool historyLoading = false;
  String? error;
  Json? pending;

  String get route => '/conversations/${widget.row['id']}';

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    poll();
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    timer?.cancel();
    draft.dispose();
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    foreground = state == AppLifecycleState.resumed;
    timer?.cancel();
    if (foreground) timer = Timer(const Duration(milliseconds: 100), poll);
  }

  void merge(Json data) {
    for (final row in rows(data)) {
      final id = row['id'] as int;
      if ((messages[id]?['revision'] as int? ?? 0) <=
          (row['revision'] as int)) {
        messages[id] = row;
      }
    }
  }

  Future<void> poll() async {
    if (!foreground || !mounted) return;
    final initial = cursor == null;
    var delay = 4000;
    try {
      final data = await widget.api.request(
        initial ? '$route/messages' : '$route/sync?cursor=$cursor',
      );
      if (!mounted) return;
      setState(() {
        merge(data);
        cursor = data['cursor'] as int;
        if (initial) before = data['before'] as int?;
        if (errors > 0 && !sending) error = null;
        errors = 0;
      });
      if (data['has_more'] == true) delay = 100;
    } catch (issue) {
      if (!mounted) return;
      setState(() {
        error = issue.toString();
        errors = min(errors + 1, 4);
      });
      if (issue is ApiFailure && [401, 403, 404].contains(issue.status)) return;
      delay = min(60000, 4000 * (1 << errors)) + Random().nextInt(900);
    }
    timer?.cancel();
    if (foreground) timer = Timer(Duration(milliseconds: delay), poll);
  }

  Future<void> loadOlder() async {
    if (historyLoading || before == null) return;
    setState(() => historyLoading = true);
    try {
      final data = await widget.api.request('$route/messages?before=$before');
      if (!mounted) return;
      setState(() {
        merge(data);
        before = data['before'] as int?;
      });
    } catch (issue) {
      if (mounted) setState(() => error = issue.toString());
    } finally {
      if (mounted) setState(() => historyLoading = false);
    }
  }

  Future<void> send() async {
    final body = draft.text.trim();
    if (body.isEmpty || sending) return;
    if (pending?['body'] != body) {
      pending = {'body': body, 'client_id': AvenziaApi.clientId()};
    }
    setState(() {
      sending = true;
      error = null;
    });
    try {
      final message = await widget.api.request(
        '$route/messages',
        method: 'POST',
        body: pending,
      );
      if (!mounted) return;
      setState(() {
        merge({
          'data': [message],
        });
        pending = null;
        if (draft.text.trim() == body) draft.clear();
      });
    } catch (issue) {
      if (mounted) setState(() => error = issue.toString());
    } finally {
      if (mounted) setState(() => sending = false);
    }
  }

  Future<void> change(Json message, bool edit) async {
    final value = edit
        ? await ask(
            context,
            'Modifier le message',
            'Message',
            initial: message['body'] as String,
          )
        : await showDialog<bool>(
            context: context,
            builder: (context) => AlertDialog(
              title: const Text('Supprimer le message ?'),
              actions: [
                TextButton(
                  onPressed: () => Navigator.pop(context, false),
                  child: const Text('Annuler'),
                ),
                FilledButton(
                  onPressed: () => Navigator.pop(context, true),
                  child: const Text('Supprimer'),
                ),
              ],
            ),
          );
    if (!mounted || value == null || value == false) return;
    try {
      final result = await widget.api.request(
        '$route/messages/${message['id']}',
        method: edit ? 'PATCH' : 'DELETE',
        body: edit ? {'body': value, 'revision': message['revision']} : null,
      );
      if (mounted) {
        setState(
          () => merge({
            'data': [result],
          }),
        );
      }
    } catch (issue) {
      if (mounted) setState(() => error = issue.toString());
    }
  }

  @override
  Widget build(BuildContext context) {
    final visible =
        messages.values.where((row) => row['deleted'] != true).toList()..sort(
          (first, second) =>
              (second['id'] as int).compareTo(first['id'] as int),
        );
    return Scaffold(
      appBar: AppBar(title: Text(widget.row['name'].toString())),
      body: SafeArea(
        child: Column(
          children: [
            if (error != null) ErrorText(error!),
            Expanded(
              child: cursor == null && error == null
                  ? const Center(child: CircularProgressIndicator())
                  : visible.isEmpty && before == null
                  ? const Center(child: Text('Aucun message à afficher.'))
                  : ListView.builder(
                      reverse: true,
                      itemCount: visible.length + (before == null ? 0 : 1),
                      itemBuilder: (context, index) {
                        if (index == visible.length) {
                          return TextButton(
                            onPressed: historyLoading ? null : loadOlder,
                            child: const Text(
                              'Afficher les messages précédents',
                            ),
                          );
                        }
                        final message = visible[index];
                        final author = message['author'] as Json;
                        return ListTile(
                          key: ValueKey(message['id']),
                          title: Text(
                            author['name'].toString(),
                            style: const TextStyle(fontWeight: FontWeight.w700),
                          ),
                          subtitle: SelectableText(message['body'].toString()),
                          trailing: author['id'] != widget.me
                              ? null
                              : PopupMenuButton<bool>(
                                  onSelected: (edit) => change(message, edit),
                                  itemBuilder: (_) => const [
                                    PopupMenuItem(
                                      value: true,
                                      child: Text('Modifier'),
                                    ),
                                    PopupMenuItem(
                                      value: false,
                                      child: Text('Supprimer'),
                                    ),
                                  ],
                                ),
                        );
                      },
                    ),
            ),
            Padding(
              padding: const EdgeInsets.all(12),
              child: Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: draft,
                      minLines: 1,
                      maxLines: 5,
                      maxLength: 4000,
                      decoration: const InputDecoration(
                        labelText: 'Écrire un message',
                        counterText: '',
                      ),
                    ),
                  ),
                  IconButton.filled(
                    onPressed: sending ? null : send,
                    tooltip: 'Envoyer',
                    icon: const Icon(Icons.send_outlined),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
