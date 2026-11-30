/**
 * =====================================================================
 * SECURE VERSION — Flaw 1: DOM-Based Cross-Site Scripting (XSS)
 * =====================================================================
 * This script reads user-controlled input from the URL fragment
 * and safely displays it as plain text using createTextNode().
 *
 * User input is never interpreted as HTML or executable JavaScript.
 * This prevents DOM-based XSS attacks through the comment preview.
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

    preview.replaceChildren();

    const label = document.createElement('strong');
    label.textContent = 'Preview:';

    const comment = document.createTextNode(
        ' ' + userControlledValue
    );

    preview.appendChild(label);
    preview.appendChild(comment);
}

}

window.addEventListener('DOMContentLoaded', renderCommentFromHash);
window.addEventListener('hashchange', renderCommentFromHash);
