(function () {
  "use strict";

  const csrfMeta = document.querySelector('meta[name="csrf-token"]');

  const csrfToken = csrfMeta?.content.trim() || "";

  const searchInput = document.getElementById("notesSearch");
  const noteCards = document.querySelectorAll(".note-card");
  const notesGrid = document.querySelector(".notes-grid");
  const totalNotesCount = document.getElementById("totalNotesCount");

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

  if (searchInput && notesGrid) {
    searchInput.addEventListener("input", function () {
      const searchText = this.value.trim().toLowerCase();

      let visibleCount = 0;

      notesGrid.querySelectorAll(".note-card").forEach((card) => {
        const searchableText = (card.dataset.search || "").toLowerCase();

        const matches = searchableText.includes(searchText);

        card.hidden = !matches;

        if (matches) {
          visibleCount++;
        }
      });

      let emptyMessage = document.getElementById("notesSearchEmpty");

      const remainingCards = notesGrid.querySelectorAll(".note-card");

      if (visibleCount === 0 && remainingCards.length > 0) {
        if (!emptyMessage) {
          emptyMessage = document.createElement("p");
          emptyMessage.id = "notesSearchEmpty";
          emptyMessage.textContent = "No notes match your search.";

          notesGrid.appendChild(emptyMessage);
        }
      } else if (emptyMessage) {
        emptyMessage.remove();
      }
    });
  }

  async function deleteNote(button) {
    const noteId = Number(button.dataset.noteId);

    if (!Number.isInteger(noteId) || noteId < 1) {
      alert("Invalid note ID.");
      return;
    }

    const confirmed = confirm(
      "Are you sure you want to delete this note? This action cannot be undone.",
    );

    if (!confirmed) {
      return;
    }

    button.disabled = true;

    try {
      const data = await apiRequest("php/delete-note.php", "POST", {
        note_id: noteId,
      });

      const noteCard = button.closest(".note-card");

      if (noteCard) {
        noteCard.remove();
      }

      if (totalNotesCount) {
        const currentCount = Number(totalNotesCount.textContent.trim());

        totalNotesCount.textContent = Math.max(0, currentCount - 1);
      }

      if (notesGrid && !notesGrid.querySelector(".note-card")) {
        const emptyMessage = document.createElement("p");

        emptyMessage.textContent = "You have not saved any notes yet.";

        notesGrid.appendChild(emptyMessage);
      }

      const dropdown = button.closest(".note-dropdown");

      if (dropdown) {
        dropdown.removeAttribute("open");
      }

      alert(data.note_id ? "Note deleted successfully." : "Note deleted.");
    } catch (error) {
      alert(error.message);

      button.disabled = false;
    }
  }

  if (notesGrid) {
    notesGrid.addEventListener("click", function (event) {
      const button = event.target.closest('[data-action="delete-note"]');

      if (!button || !notesGrid.contains(button)) {
        return;
      }

      deleteNote(button);
    });
  }
})();
