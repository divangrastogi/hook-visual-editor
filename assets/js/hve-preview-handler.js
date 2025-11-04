/**
 * Hook Visual Editor - Preview Frame Handler
 * Runs inside preview iframe for hook highlighting and live updates
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

(function () {
  "use strict";

  const HVE_Preview = {
    currentHighlight: null,

    /**
     * Initialize
     */
    init: function () {
      this.listenForMessages();
      this.notifyReady();
      this.setupHookMarkers();
    },

    /**
     * Listen for messages from parent
     */
    listenForMessages: function () {
      window.addEventListener("message", (e) => {
        switch (e.data.type) {
          case "hve_highlight_hook":
            this.highlightHook(e.data.hook);
            break;
          case "hve_update_hook":
            this.updateHook(e.data.hook, e.data.content);
            break;
          case "hve_clear_highlight":
            this.clearHighlight();
            break;
        }
      });
    },

    /**
     * Notify parent ready
     */
    notifyReady: function () {
      window.parent.postMessage(
        {
          type: "hve_preview_ready",
        },
        "*",
      );
    },

    /**
     * Setup hook markers
     */
    setupHookMarkers: function () {
      const markers = document.querySelectorAll(".hve-hook-marker");

      markers.forEach((marker) => {
        marker.addEventListener("click", (e) => {
          e.stopPropagation();
          const hookName = marker.getAttribute("data-hook");

          window.parent.postMessage(
            {
              type: "hve_select_hook",
              hook: hookName,
            },
            "*",
          );
        });
      });
    },

    /**
     * Highlight hook
     */
    highlightHook: function (hookName) {
      this.clearHighlight();

      const marker = document.querySelector(
        `.hve-hook-marker[data-hook="${hookName}"]`,
      );

      if (marker) {
        marker.classList.add("hve-highlight");
        this.currentHighlight = marker;

        marker.scrollIntoView({
          behavior: "smooth",
          block: "center",
        });
      }
    },

    /**
     * Update hook content
     */
    updateHook: function (hookName, content) {
      const marker = document.querySelector(
        `.hve-hook-marker[data-hook="${hookName}"]`,
      );

      if (marker) {
        if (!marker.hasAttribute("data-original-content")) {
          marker.setAttribute("data-original-content", marker.innerHTML);
        }

        marker.innerHTML = content;
        marker.classList.add("hve-preview-active");
      }
    },

    /**
     * Clear highlights
     */
    clearHighlight: function () {
      if (this.currentHighlight) {
        this.currentHighlight.classList.remove("hve-highlight");
        this.currentHighlight = null;
      }

      document
        .querySelectorAll(".hve-hook-marker.hve-highlight")
        .forEach((el) => {
          el.classList.remove("hve-highlight");
        });
    },
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", () => {
      HVE_Preview.init();
    });
  } else {
    HVE_Preview.init();
  }
})();
