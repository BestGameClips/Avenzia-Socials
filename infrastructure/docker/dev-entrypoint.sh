#!/bin/sh
set -eu

mkdir -p storage/app/private storage/framework/cache/data storage/framework/sessions \
    storage/framework/views storage/logs bootstrap/cache
credentials=storage/app/private/local-bootstrap.env

if [ ! -s "$credentials" ]; then
    temporary=$(mktemp "${credentials}.XXXXXX")
    trap 'rm -f "$temporary"' EXIT
    php -r 'printf("APP_KEY=base64:%s\nAVENZIA_SETUP_TOKEN=%s\n", base64_encode(random_bytes(32)), bin2hex(random_bytes(32)));' > "$temporary"
    mv "$temporary" "$credentials"
    trap - EXIT
fi

set -a
. "./$credentials"
set +a

composer install --no-interaction --prefer-dist
exec "$@"
