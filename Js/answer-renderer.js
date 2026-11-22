(function () {
  "use strict";

  const allowedTags = [
    "p",
    "h1",
    "h2",
    "h3",
    "h4",
    "ul",
    "ol",
    "li",
    "strong",
    "em",
    "del",
    "blockquote",
    "pre",
    "code",
    "a",
    "hr",
    "br",
  ];

  const allowedAttributes = ["href", "title"];

  window.renderKnoveraAnswer = function (markdown, container) {
    if (!container || typeof markdown !== "string") {
      return;
    }

    if (typeof marked === "undefined" || typeof DOMPurify === "undefined") {
      container.textContent = markdown;
      return;
    }

    const generatedHtml = marked.parse(markdown, {
      gfm: true,
      breaks: true,
    });

    const safeHtml = DOMPurify.sanitize(generatedHtml, {
      ALLOWED_TAGS: allowedTags,
      ALLOWED_ATTR: allowedAttributes,
      ALLOW_DATA_ATTR: false,
      ALLOW_ARIA_ATTR: false,

      FORBID_TAGS: [
        "style",
        "script",
        "iframe",
        "object",
        "embed",
        "form",
        "input",
        "svg",
        "math",
      ],

      FORBID_ATTR: ["style", "onerror", "onclick", "onload", "src"],
    });

    container.innerHTML = safeHtml;
  };
})();
