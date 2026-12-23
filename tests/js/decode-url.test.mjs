import test from "node:test";
import assert from "node:assert/strict";
import { decodeUrl } from "../../admin/src/utils/decodeUrl.js";

test("a well-formed URL is decoded", () => {
  assert.equal(decodeUrl("https://a.test/?q=a%20b%E2%9C%93"), "https://a.test/?q=a b✓");
});

test("a URL with a malformed escape is shown as logged", () => {
  for (const url of [
    "https://a.test/?off=100%",
    "https://a.test/?q=%zz",
    "https://a.test/?q=%E2%9C",
  ]) {
    assert.equal(decodeUrl(url), url);
  }
});
