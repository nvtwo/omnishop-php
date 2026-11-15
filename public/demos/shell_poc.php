<?php
// =====================================================================
// HARMLESS proof-of-concept payload for Flaw 3 (Unrestricted File Upload).
//
// This file deliberately does NOTHING dangerous: no shell commands, no
// file system access, no credential access, no reverse shell. It only
// prints a fixed confirmation message to prove that a ".php" file
// uploaded through the avatar upload form was stored in a public,
// script-executing directory and can be invoked directly by URL.
//
// Usage in the demo:
//   1. Download this file (or copy its contents) and save it locally
//      as shell.php.
//   2. Log in as the merchant and go to /merchant_upload_avatar.php.
//   3. Upload shell.php as the "avatar" (the client-side check only
//      blocks the <select> file dialog's default filter, not an actual
//      .php file picked via "All files"; a raw multipart request also
//      bypasses it entirely, see README.md).
//   4. Visit /uploads/avatars/shell.php directly.
// =====================================================================
echo "OmniShop Flaw 3 PoC: PHP execution confirmed in public upload directory.";
