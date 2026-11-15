/**
 * =====================================================================
 *  INTENTIONALLY VULNERABLE — Flaw 1: DOM-Based Cross-Site Scripting
 * =====================================================================
 * This script reads a user-controlled value straight from the URL
 * fragment (location.hash) and writes it into the page using innerHTML,
 * with no sanitization or encoding. Because the fragment is read and
 * used entirely in the browser, this is a classic DOM-based XSS sink:
 * the malicious payload never has to touch the server at all.
 *
 * DO NOT "fix" this file as part of ordinary maintenance — it is the
 * assigned vulnerability for this lab. See README.md Flaw 1 for the
 * approved secure fix (documentation only) and public/demos/xss_demo.html
 * for a harmless local proof-of-concept.
 * =====================================================================
 */

function renderCommentFromHash() {
  const preview = document.getElementById('commentPreview');
  if (!preview) return;

  // Expected format: #comment=<value>
  const hash = decodeURIComponent(window.location.hash.replace(/^#/, ''));
  const match = hash.match(/comment=(.*)$/);

  if (match) {
    const userControlledValue = match[1];
    // VULNERABLE SINK: untrusted data written via innerHTML with no
    // escaping/sanitization.
    preview.innerHTML = '<strong>Preview:</strong> ' + userControlledValue;
  } else {
    preview.textContent = 'No comment preview yet.';
  }
}

window.addEventListener('DOMContentLoaded', renderCommentFromHash);
window.addEventListener('hashchange', renderCommentFromHash);
