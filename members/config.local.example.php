<?php
// Copy to members/config.local.php on the server or local machine.
// Do not commit config.local.php.

putenv('CHORDLINK_DB_HOST=localhost');
putenv('CHORDLINK_DB_NAME=');
putenv('CHORDLINK_DB_USER=');
putenv('CHORDLINK_DB_PASS=');

putenv('CHORDLINK_STRIPE_SECRET_KEY=');
putenv('CHORDLINK_STRIPE_WEBHOOK_SECRET=');

// Bare for en testinstallasjon med Stripe-testnøkler (sk_test_...).
// Tomme verdier betyr produksjonsprisene og https://rockeskolen.com.
putenv('CHORDLINK_STRIPE_PRICE_VIP_MONTHLY=');
putenv('CHORDLINK_STRIPE_PRICE_VIP_YEARLY=');
putenv('ROCKESKOLEN_PUBLIC_BASE_URL=');
