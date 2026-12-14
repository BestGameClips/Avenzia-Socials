import 'package:flutter_test/flutter_test.dart';
import 'package:socials/api.dart';
import 'package:socials/main.dart';

void main() {
  testWidgets('ouvre la sélection d’instance', (tester) async {
    await tester.pumpWidget(const AvenziaApp());
    expect(find.text('Choisir une instance'), findsOneWidget);
    expect(find.text('Adresse HTTPS de l’instance'), findsOneWidget);
  });

  test('limite les instances à leur origine HTTPS', () {
    expect(
      AvenziaApi.parseInstance('https://socials.example.net').host,
      'socials.example.net',
    );
    expect(
      () => AvenziaApi.parseInstance('http://socials.example.net'),
      throwsA(isA<ApiFailure>()),
    );
    expect(
      () => AvenziaApi.parseInstance('https://socials.example.net/api'),
      throwsA(isA<ApiFailure>()),
    );
  });

  test('crée des UUID v4 distincts pour les envois', () {
    final id = AvenziaApi.clientId();
    expect(
      id,
      matches(
        RegExp(
          r'^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$',
        ),
      ),
    );
    expect(AvenziaApi.clientId(), isNot(id));
  });
}
