(function () {
  "use strict";

  const csrfMeta = document.querySelector('meta[name="csrf-token"]');

  const csrfToken = csrfMeta?.content.trim() || "";

  const page = document.body.dataset.page;
  const input = document.getElementById("chatInput");
  const sendButton = document.getElementById("sendButton");

  let isSending = false;

  const threadContainer = document.getElementById("threadMessages");
  const recentContainer = document.getElementById("recentConversations");

  const params = new URLSearchParams(window.location.search);
  const conversationId = params.get("id");

  async function apiRequest(url, method = "GET", body = null) {
    const options = {
      method,
      headers: {
        Accept: "application/json",
      },
      credentials: "same-origin",
    };

    if (method === "POST") {
      if (!csrfToken) {
        throw new Error("CSRF token is missing. Please refresh the page.");
      }

      options.headers["Content-Type"] = "application/json";
      options.headers["X-CSRF-Token"] = csrfToken;
      options.body = JSON.stringify(body || {});
    }

    const response = await fetch(url, options);

    let result;

    try {
      result = await response.json();
    } catch {
      throw new Error("The server returned an invalid response.");
    }

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Something went wrong.");
    }

    return result.data;
  }

  function showMessage(message) {
    alert(message);
  }

  function formatConversationTime(dateTime) {
    if (!dateTime) return "";

    const date = new Date(dateTime.replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
      return "";
    }

    return date.toLocaleString([], {
      dateStyle: "medium",
      timeStyle: "short",
    });
  }

  function setLoading(loading) {
    if (!sendButton) return;

    sendButton.disabled = loading;

    sendButton.setAttribute("aria-busy", loading ? "true" : "false");

    if (loading) {
      if (!sendButton.dataset.originalHtml) {
        sendButton.dataset.originalHtml = sendButton.innerHTML;
      }

      sendButton.firstChild.textContent = "Generating...";
    } else if (sendButton.dataset.originalHtml) {
      sendButton.innerHTML = sendButton.dataset.originalHtml;

      delete sendButton.dataset.originalHtml;
    }
  }

  function showAiLoading(targetElement = null) {
    if (!threadContainer) return null;

    const wrapper = document.createElement("div");
    wrapper.className = "ai-message ai-loading-message";

    const avatar = document.createElement("span");
    avatar.className = "ai-message__avatar";

    const avatarImage = document.createElement("img");
    avatarImage.src = "icons/logo.svg";
    avatarImage.alt = "Knovera";

    avatar.appendChild(avatarImage);

    const loadingText = document.createElement("span");
    loadingText.className = "ai-loading-text";
    loadingText.textContent = "Generating...";

    wrapper.append(avatar, loadingText);

    if (targetElement && targetElement.parentNode) {
      targetElement.replaceWith(wrapper);
    } else {
      threadContainer.appendChild(wrapper);
    }

    window.scrollTo({
      top: document.body.scrollHeight,
      behavior: "smooth",
    });

    return {
      element: wrapper,
      originalElement: targetElement,
    };
  }

  function hideAiLoading(loadingState, restoreOriginal = false) {
    if (!loadingState) return;

    const { element, originalElement } = loadingState;

    if (restoreOriginal && originalElement && element.isConnected) {
      element.replaceWith(originalElement);
    } else {
      element.remove();
    }
  }

  function createButton(label, action, messageId, iconPath) {
    const button = document.createElement("button");

    button.type = "button";
    button.className = "action-btn";
    button.setAttribute("aria-label", label);
    button.setAttribute("title", label);

    if (action) {
      button.dataset.action = action;
      button.dataset.messageId = String(messageId);
    }

    const icon = document.createElement("img");
    icon.src = iconPath;
    icon.alt = "";

    button.appendChild(icon);

    return button;
  }

  function renderMessage(message) {
    const isUser = message.role === "user";

    const wrapper = document.createElement("div");

    if (isUser) {
      wrapper.className = "user-message";

      const bubble = document.createElement("p");
      bubble.className = "user-message__bubble";

      bubble.textContent = message.content;

      const actions = document.createElement("div");
      actions.className = "message-actions";

      actions.append(
        createButton(
          "Copy",
          "copy",
          message.id,
          "Icons/main-chat/div1/copy.svg",
        ),
        createButton(
          "Edit",
          "edit",
          message.id,
          "Icons/main-chat/div1/edit.svg",
        ),
        createButton(
          "Share",
          null,
          message.id,
          "Icons/main-chat/div1/share.svg",
        ),
      );

      wrapper.append(bubble, actions);
    } else {
      wrapper.className = "ai-message";

      const avatar = document.createElement("span");
      avatar.className = "ai-message__avatar";

      const avatarImage = document.createElement("img");
      avatarImage.src = "icons/logo.svg";
      avatarImage.alt = "Knovera";

      avatar.appendChild(avatarImage);

      const body = document.createElement("div");
      body.className = "ai-message__body";

      const card = document.createElement("article");
      card.className = "answer-card";

      const answer = document.createElement("div");
      answer.className = "ai-answer";

      window.renderKnoveraAnswer(message.content, answer);

      card.appendChild(answer);

      const actions = document.createElement("div");
      actions.className = "answer-actions";

      const left = document.createElement("div");
      left.className = "message-actions";

      left.append(
        createButton(
          "Copy",
          "copy",
          message.id,
          "Icons/main-chat/div1/copy.svg",
        ),
        createButton(
          "Good answer",
          null,
          message.id,
          "Icons/main-chat/div3/good-rate.svg",
        ),
        createButton(
          "Bad answer",
          null,
          message.id,
          "Icons/main-chat/div3/bad-rate.svg",
        ),
        createButton(
          "Regenerate",
          "regenerate",
          message.id,
          "Icons/main-chat/div3/reload.svg",
        ),
        createButton(
          "Share",
          null,
          message.id,
          "Icons/main-chat/div1/share.svg",
        ),
      );

      const right = document.createElement("div");
      right.className = "answer-actions__right";

      const saveButton = document.createElement("button");
      saveButton.type = "button";
      saveButton.className = "chip-btn chip-btn--light";

      const saveIcon = document.createElement("img");
      saveIcon.src = "Icons/Navbar/saved.svg";
      saveIcon.alt = "";

      saveButton.append(saveIcon, document.createTextNode("Save as note"));

      saveButton.dataset.action = "save-note";
      saveButton.dataset.messageId = String(message.id);

      const quizButton = document.createElement("button");
      quizButton.type = "button";
      quizButton.className = "chip-btn chip-btn--primary";

      const quizIcon = document.createElement("img");
      quizIcon.src = "Icons/main-chat/div3/create.svg";
      quizIcon.alt = "";

      quizButton.append(quizIcon, document.createTextNode("Create quiz"));

      right.append(saveButton, quizButton);

      actions.append(left, right);

      body.append(card, actions);
      wrapper.append(avatar, body);
    }

    return wrapper;
  }

  async function loadMessages() {
    if (!threadContainer || !conversationId) return;

    try {
      const data = await apiRequest(
        "php/get-messages.php?conversation_id=" +
          encodeURIComponent(conversationId),
      );

      threadContainer.replaceChildren();

      if (!data.messages.length) {
        const empty = document.createElement("p");
        empty.className = "thread__time";
        empty.textContent = "No messages in this conversation yet.";
        threadContainer.appendChild(empty);
        return;
      }

      const firstMessage = data.messages[0];

      const timestamp = document.createElement("p");
      timestamp.className = "thread__time";
      timestamp.textContent = formatConversationTime(firstMessage.created_at);

      threadContainer.appendChild(timestamp);

      data.messages.forEach((message) => {
        threadContainer.appendChild(renderMessage(message));
      });

      window.scrollTo({
        top: document.body.scrollHeight,
        behavior: "smooth",
      });
    } catch (error) {
      threadContainer.textContent = error.message;
    }
  }

  async function loadRecentConversations() {
    if (!recentContainer) return;

    try {
      const data = await apiRequest("php/get-conversations.php");

      recentContainer.replaceChildren();

      if (!data.conversations.length) {
        const empty = document.createElement("p");
        empty.textContent = "Your recent topics will appear here.";
        recentContainer.appendChild(empty);
        return;
      }

      data.conversations.slice(0, 3).forEach((conversation) => {
        const link = document.createElement("a");

        link.className = "recent-card";
        link.href = "chat-thread.php?id=" + encodeURIComponent(conversation.id);

        const icon = document.createElement("span");
        icon.className = "icon-box icon-box--blue";
        icon.textContent = "✦";

        const body = document.createElement("span");
        body.className = "recent-card__body";

        const title = document.createElement("p");
        title.className = "recent-card__title";
        title.textContent = conversation.title;

        const meta = document.createElement("p");
        meta.className = "recent-card__meta";

        const date = new Date(conversation.updated_at.replace(" ", "T"));

        meta.textContent = "Updated " + date.toLocaleDateString();

        body.append(title, meta);
        link.append(icon, body);

        recentContainer.appendChild(link);
      });
    } catch (error) {
      recentContainer.textContent = error.message;
    }
  }

  async function sendMessage() {
    if (!input || !sendButton) return;

    const message = input.value.trim();

    if (!message) {
      showMessage("Please enter a question first.");
      input.focus();
      return;
    }

    if (message.length > 12000) {
      showMessage("Your question is too long.");
      return;
    }

    setLoading(true);

    const loadingElement = showAiLoading();

    try {
      const data = await apiRequest("php/send-message.php", "POST", {
        message,
        conversation_id: page === "thread" ? conversationId : null,
      });

      if (page === "chat") {
        window.location.href =
          "chat-thread.php?id=" + encodeURIComponent(data.conversation_id);
        return;
      }

      input.value = "";
      await loadMessages();
    } catch (error) {
      showMessage(error.message);
    } finally {
      hideAiLoading(loadingElement);
      setLoading(false);
    }
  }

  async function handleAction(event) {
    const button = event.target.closest("[data-action]");

    if (!button) return;

    const action = button.dataset.action;
    const messageId = Number(button.dataset.messageId);

    if (action === "copy") {
      const messageElement = button.closest(".user-message, .ai-message");

      const text =
        messageElement?.querySelector(".user-message__bubble, .ai-answer")
          ?.textContent || "";

      try {
        await navigator.clipboard.writeText(text);
        showMessage("Copied to clipboard.");
      } catch {
        showMessage("Copy failed. Please select and copy the text manually.");
      }

      return;
    }

    if (action === "edit") {
      const newMessage = prompt("Edit your question:");

      if (newMessage === null || !newMessage.trim()) return;

      const userMessageElement = button.closest(".user-message");
      const oldAnswerElement = userMessageElement?.nextElementSibling;

      const targetAnswer = oldAnswerElement?.classList.contains("ai-message")
        ? oldAnswerElement
        : null;

      const loadingState = showAiLoading(targetAnswer);

      let completed = false;

      try {
        await apiRequest("php/edit-message.php", "POST", {
          message_id: messageId,
          message: newMessage.trim(),
        });

        completed = true;

        await loadMessages();
      } catch (error) {
        showMessage(error.message);
      } finally {
        hideAiLoading(loadingState, !completed);
      }

      return;
    }

    if (action === "regenerate") {
      button.disabled = true;

      const oldAnswerElement = button.closest(".ai-message");

      const loadingState = showAiLoading(oldAnswerElement);

      let completed = false;

      try {
        await apiRequest("php/regenerate-answer.php", "POST", {
          message_id: messageId,
        });

        completed = true;

        await loadMessages();
      } catch (error) {
        showMessage(error.message);
      } finally {
        hideAiLoading(loadingState, !completed);

        button.disabled = false;
      }

      return;
    }

    if (action === "save-note") {
      button.disabled = true;

      try {
        const data = await apiRequest("php/save-note.php", "POST", {
          message_id: messageId,
        });

        showMessage(
          data.already_saved
            ? "This answer is already saved."
            : "Note saved successfully.",
        );
      } catch (error) {
        showMessage(error.message);
      } finally {
        button.disabled = false;
      }

      return;
    }
  }

  if (sendButton) {
    sendButton.addEventListener("click", sendMessage);
  }

  if (input) {
    input.addEventListener("keydown", (event) => {
      if (event.key === "Enter" && !event.shiftKey) {
        event.preventDefault();
        sendMessage();
      }
    });
  }

  if (threadContainer) {
    threadContainer.addEventListener("click", handleAction);
  }

  if (page === "chat") {
    loadRecentConversations();
  }

  if (page === "thread") {
    if (!conversationId || !/^\d+$/.test(conversationId)) {
      threadContainer.textContent = "Invalid conversation address.";
    } else {
      loadMessages();
    }
  }
})();
