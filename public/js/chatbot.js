(function () {
  "use strict";

  var root = document.getElementById("swh-chatbot");
  if (!root) return;

  var endpoint = root.getAttribute("data-endpoint");
  var csrf = root.getAttribute("data-csrf");
  var geminiReady = root.getAttribute("data-gemini-ready") === "1";
  var toggles = document.querySelectorAll(".js-swh-chat-toggle");
  var panel = document.getElementById("swh-chatbot-panel");
  var closeBtn = document.getElementById("swh-chatbot-close");
  var messages = document.getElementById("swh-chatbot-messages");
  var quick = document.getElementById("swh-chatbot-quick");
  var form = document.getElementById("swh-chatbot-form");
  var input = document.getElementById("swh-chatbot-input");
  var sendBtn = document.getElementById("swh-chatbot-send");
  var modeLabel = document.getElementById("swh-chatbot-mode-label");
  var welcomed = false;
  var chatMode = null;
  var comparePicks = [];
  var history = [];

  function pushHistory(role, content) {
    history.push({ role: role, content: String(content || "").slice(0, 500) });
    if (history.length > 10) {
      history = history.slice(-10);
    }
  }

  function setToggleState(open) {
    toggles.forEach(function (el) {
      el.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  function openPanel() {
    panel.classList.add("is-open");
    panel.setAttribute("aria-hidden", "false");
    setToggleState(true);
    if (modeLabel) {
      modeLabel.textContent = geminiReady
        ? "Chat naturally · products from live MySQL"
        : "Add GEMINI_API_KEY in .env to enable AI";
    }
    if (!welcomed) {
      welcomed = true;
      var intro = geminiReady
        ? "Hey — I’m your AI assistant.\nChat with me anytime. When you ask about watches, prices, stock or features, I’ll look them up in our MySQL catalogue so answers stay accurate."
        : "AI is not configured yet.\nAdd GEMINI_API_KEY to .env, set GEMINI_ENABLED=true, then run php artisan config:clear.";
      appendBot(
        intro,
        [
          "Men's watches",
          "Women's watches",
          "Compare 2 watches",
          "Help me choose",
          "How to order",
        ],
        [],
        null
      );
    }
    setTimeout(function () {
      input.focus();
    }, 50);
  }

  function closePanel() {
    panel.classList.remove("is-open");
    panel.setAttribute("aria-hidden", "true");
    setToggleState(false);
  }

  function togglePanel(e) {
    if (e) {
      e.preventDefault();
    }
    if (panel.classList.contains("is-open")) {
      closePanel();
    } else {
      openPanel();
    }
  }

  function linkify(text) {
    var escaped = text
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;");
    return escaped.replace(
      /(https?:\/\/[^\s]+|\/[a-zA-Z0-9\-._~:\/?#\[\]@!$&'()*+,;=%]+)/g,
      function (url) {
        return '<a href="' + url + '" target="_blank" rel="noopener">' + url + "</a>";
      }
    );
  }

  function renderProducts(products) {
    if (!products || !products.length) return "";
    var html = '<div class="swh-chat-products">';
    products.forEach(function (p) {
      var img = p.image
        ? '<img src="' + p.image + '" alt="">'
        : '<img src="' +
          (window.location.origin + "/images/product-single-1.jpg") +
          '" alt="">';
      var picked =
        comparePicks.indexOf(p.slug) !== -1 || p.selected ? " is-selected" : "";
      var hint =
        chatMode === "compare_pick"
          ? comparePicks.indexOf(p.slug) !== -1
            ? "Selected for compare"
            : comparePicks.length === 0
              ? "Tap as watch #1"
              : "Tap as watch #2"
          : p.selected
            ? "Selected"
            : "Tap for details";
      html +=
        '<button type="button" class="swh-chat-product' +
        picked +
        '" data-slug="' +
        encodeURIComponent(p.slug || "") +
        '" data-name="' +
        String(p.name || "").replace(/"/g, "&quot;") +
        '">' +
        img +
        '<div class="swh-chat-product-meta">' +
        "<strong>" +
        p.name +
        "</strong>" +
        "<span>" +
        p.price +
        " · " +
        (p.stock > 0 ? "In stock" : "Out of stock") +
        " · " +
        hint +
        "</span>" +
        "</div></button>";
    });
    html += "</div>";
    return html;
  }

  function bindProductClicks(container) {
    if (!container) return;
    container.querySelectorAll(".swh-chat-product").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var slug = decodeURIComponent(btn.getAttribute("data-slug") || "");
        var name = btn.getAttribute("data-name") || "this watch";
        if (!slug) return;

        if (chatMode === "compare_pick") {
          if (comparePicks.indexOf(slug) !== -1) {
            return;
          }
          comparePicks.push(slug);
          btn.classList.add("is-selected");

          if (comparePicks.length === 1) {
            appendBot(
              "Nice — “" +
                name +
                "” is watch #1.\nNow tap a second watch to compare.",
              ["Compare 2 watches", "Help me choose"],
              [],
              "compare_pick"
            );
            return;
          }

          if (comparePicks.length >= 2) {
            var a = comparePicks[0];
            var b = comparePicks[1];
            comparePicks = [];
            chatMode = null;
            sendMessage(
              "Compare these two watches",
              "compare:" + a + "|" + b
            );
          }
          return;
        }

        sendMessage("Tell me about " + name, "details:" + slug);
      });
    });
  }

  function setQuickReplies(items) {
    quick.innerHTML = "";
    (items || []).forEach(function (item) {
      var label = typeof item === "string" ? item : item.label;
      var message = typeof item === "string" ? item : item.message;
      if (!label) return;
      var btn = document.createElement("button");
      btn.type = "button";
      btn.textContent = label;
      btn.addEventListener("click", function () {
        sendMessage(label, message);
      });
      quick.appendChild(btn);
    });
  }

  function appendBubble(html, who) {
    var div = document.createElement("div");
    div.className = "swh-chat-bubble is-" + who;
    div.innerHTML = html;
    messages.appendChild(div);
    messages.scrollTop = messages.scrollHeight;
    bindProductClicks(div);
    return div;
  }

  function appendBot(text, quickReplies, products, mode) {
    if (arguments.length >= 4) {
      if (mode === "compare_pick") {
        if (chatMode !== "compare_pick") {
          comparePicks = [];
        }
        chatMode = "compare_pick";
      } else {
        chatMode = mode || null;
      }
    }
    var html = linkify(text) + renderProducts(products || []);
    appendBubble(html, "bot");
    setQuickReplies(quickReplies);
  }

  function appendUser(text) {
    appendBubble(linkify(text), "user");
  }

  function sendMessage(displayText, apiMessage) {
    var text = (displayText || "").trim();
    var payload = (apiMessage || displayText || "").trim();
    if (!text && !payload) return;
    if (!text) text = payload;

    appendUser(text);
    pushHistory("user", payload);
    setQuickReplies([]);
    input.value = "";
    sendBtn.disabled = true;

    var typing = document.createElement("div");
    typing.className = "swh-chat-typing";
    typing.textContent = "AI is thinking…";
    messages.appendChild(typing);
    messages.scrollTop = messages.scrollHeight;

    fetch(endpoint, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        "X-CSRF-TOKEN": csrf,
        "X-Requested-With": "XMLHttpRequest",
      },
      body: JSON.stringify({
        message: payload,
        history: history.slice(0, -1),
      }),
    })
      .then(function (res) {
        return res.json().then(function (data) {
          return { ok: res.ok, data: data };
        });
      })
      .then(function (result) {
        typing.remove();
        if (!result.ok) {
          appendBot(
            "Sorry, something went wrong. Please try again or use the Contact page.",
            ["Contact us", "Shop all"],
            [],
            null
          );
          return;
        }
        var reply = result.data.reply || "How else can I help?";
        pushHistory("assistant", reply);
        appendBot(
          reply,
          result.data.quick_replies || [],
          result.data.products || [],
          result.data.mode
        );
      })
      .catch(function () {
        typing.remove();
        appendBot(
          "I could not reach the server. Please check your connection and try again.",
          ["Contact us"],
          [],
          null
        );
      })
      .finally(function () {
        sendBtn.disabled = false;
        input.focus();
      });
  }

  toggles.forEach(function (el) {
    el.addEventListener("click", togglePanel);
  });

  closeBtn.addEventListener("click", closePanel);

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    sendMessage(input.value);
  });
})();
