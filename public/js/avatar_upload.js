// Client-side-only extension check (Flaw 3). This is intentionally the
// ONLY validation performed on the file — it is trivial to bypass by
// crafting a raw multipart/form-data request (e.g. via curl or Burp)
// that skips the browser entirely, since the server performs no
// equivalent check. See merchant_upload_avatar.php for the vulnerable
// server-side handling and public/demos/upload_demo.html for a guided
// walkthrough of the bypass.

const avatarForm = document.getElementById('avatarForm');
const avatarInput = document.getElementById('avatar');
const msg = document.getElementById('clientValidationMsg');

const ALLOWED_EXTENSIONS = ['png', 'jpg', 'jpeg'];

avatarForm.addEventListener('submit', (e) => {
  const file = avatarInput.files[0];
  if (!file) return;

  const ext = file.name.split('.').pop().toLowerCase();
  if (!ALLOWED_EXTENSIONS.includes(ext)) {
    e.preventDefault();
    msg.textContent = 'Only PNG, JPG, or JPEG files are allowed (client-side check only).';
    msg.style.color = '#dc2626';
  } else {
    msg.textContent = '';
  }
});
