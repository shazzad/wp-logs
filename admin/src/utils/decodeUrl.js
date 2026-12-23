/**
 * Decode a logged URL for display.
 *
 * decodeURIComponent() throws on a malformed escape such as "100%" or a URL
 * cut in the middle of "%E2%9C%93". A logged URL can hold anything, so such a
 * URL is shown as it was logged.
 *
 * @param {string} url Logged URL.
 * @return {string} The decoded URL, or the URL as logged.
 */
export function decodeUrl(url) {
  try {
    return decodeURIComponent(url);
  } catch (e) {
    return url;
  }
}
