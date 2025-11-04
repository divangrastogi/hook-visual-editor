/**
 * Hook Visual Editor - Main Editor Controller
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

(function ($) {
  "use strict";

  /**
   * Main HVE Editor Object
   */
  const HVE_Editor = {
    config: {
      ajaxUrl: hveData.ajaxUrl,
      nonce: hveData.nonce,
      currentUrl: hveData.currentUrl,
      postId: hveData.postId,
    },

    state: {
      selectedHook: null,
      hooks: [],
      currentScope: "global",
      currentPriority: 10,
      isDirty: false,
      isPreviewMode: false,
    },

    cache: {},

    /**
     * Initialize editor
     */
    init: function () {
      this.cacheElements();
      this.bindEvents();
      this.loadHooks();
      this.setupPreview();
      this.initAutoSave();
    },

    /**
     * Cache DOM elements
     */
    cacheElements: function () {
      this.cache = {
        $panel: $("#hve-editor-panel"),
        $preview: $("#hve-preview-area"),
        $hookSearch: $("#hve-hook-search"),
        $hookList: $(".hve-hook-list"),
        $hookInfo: $(".hve-hook-info"),
        $contentEditor: $(".hve-content-editor"),
        $scopeSettings: $(".hve-scope-settings"),
        $prioritySettings: $(".hve-priority-settings"),
        $tabs: $(".hve-tab"),
        $htmlEditor: $("#hve-html-editor"),
        $shortcodeEditor: $("#hve-shortcode-editor"),
        $saveBtn: $("#hve-save-btn"),
        $previewBtn: $("#hve-preview-btn"),
        $clearBtn: $("#hve-clear-btn"),
        $closeBtn: $(".hve-close"),
        $loadingOverlay: $(".hve-loading-overlay"),
        $previewFrame: $("#hve-preview-frame"),
      };
    },

    /**
     * Bind event handlers
     */
    bindEvents: function () {
      this.cache.$hookSearch.on("input", this.filterHooks.bind(this));
      this.cache.$hookList.on(
        "click",
        ".hve-hook-item",
        this.selectHook.bind(this),
      );
      this.cache.$tabs.on("click", this.switchTab.bind(this));
      this.cache.$htmlEditor.on("input", this.handleContentChange.bind(this));
      this.cache.$shortcodeEditor.on(
        "input",
        this.handleContentChange.bind(this),
      );
      $('input[name="hve-scope"]').on(
        "change",
        this.handleScopeChange.bind(this),
      );
      $(".hve-preset-btn").on("click", this.handlePriorityPreset.bind(this));
      $("#hve-priority").on("input", this.handlePriorityChange.bind(this));
      this.cache.$saveBtn.on("click", this.saveChanges.bind(this));
      this.cache.$previewBtn.on("click", this.togglePreview.bind(this));
      this.cache.$clearBtn.on("click", this.clearContent.bind(this));
      this.cache.$closeBtn.on("click", this.closeEditor.bind(this));
      $(document).on("keydown", this.handleKeyboard.bind(this));
      $(window).on("beforeunload", this.handleBeforeUnload.bind(this));
    },

    /**
     * Load hooks via AJAX
     */
    loadHooks: function () {
      this.showLoading();

      $.ajax({
        url: this.config.ajaxUrl,
        type: "POST",
        data: {
          action: "hve_get_hooks",
          nonce: this.config.nonce,
          url: this.config.currentUrl,
        },
        success: (response) => {
          if (response.success) {
            this.state.hooks = response.data.hooks;
            this.renderHooks(response.data.hooks);
          } else {
            this.showError(response.data.message);
          }
        },
        error: (xhr, status, error) => {
          this.showError("Failed to load hooks: " + error);
        },
        complete: () => {
          this.hideLoading();
        },
      });
    },

    /**
     * Render hooks in list
     */
    renderHooks: function (hooks) {
      const categories = {
        core: [],
        theme: [],
        plugins: [],
      };

      Object.keys(hooks).forEach((category) => {
        if (hooks[category]) {
          Object.keys(hooks[category]).forEach((hookName) => {
            categories[this.mapCategory(category)].push({
              name: hookName,
              ...hooks[category][hookName],
            });
          });
        }
      });

      Object.keys(categories).forEach((category) => {
        const $list = $(`.hve-hooks[data-category="${category}"]`);
        $list.empty();

        categories[category].forEach((hook) => {
          const $item = $("<li>").append(
            $("<button>")
              .addClass("hve-hook-item")
              .attr("data-hook", hook.name)
              .attr("data-type", hook.type)
              .text(hook.name),
          );
          $list.append($item);
        });
      });
    },

    /**
     * Map category names
     */
    mapCategory: function (category) {
      const map = {
        wordpress: "core",
        theme: "theme",
        plugin: "plugins",
      };
      return map[category] || "plugins";
    },

    /**
     * Filter hooks based on search
     */
    filterHooks: function (e) {
      const query = $(e.target).val().toLowerCase();

      $(".hve-hook-item").each(function () {
        const hookName = $(this).text().toLowerCase();
        $(this).parent().toggle(hookName.includes(query));
      });
    },

    /**
     * Handle hook selection
     */
    selectHook: function (e) {
      e.preventDefault();

      const $item = $(e.currentTarget);
      const hookName = $item.data("hook");

      $(".hve-hook-item").removeClass("active");
      $item.addClass("active");

      this.state.selectedHook = hookName;
      this.loadHookData(hookName);

      this.cache.$hookInfo.slideDown();
      this.cache.$contentEditor.slideDown();
      this.cache.$scopeSettings.slideDown();
      this.cache.$prioritySettings.slideDown();

      this.highlightHook(hookName);
    },

    /**
     * Load hook data
     */
    loadHookData: function (hookName) {
      this.showLoading();

      $.ajax({
        url: this.config.ajaxUrl,
        type: "POST",
        data: {
          action: "hve_get_hook_content",
          nonce: this.config.nonce,
          hook: hookName,
          post_id: this.config.postId,
        },
        success: (response) => {
          if (response.success) {
            this.populateHookInfo(response.data);
            this.populateEditors(response.data.content);

            if (response.data.scope) {
              this.state.currentScope = response.data.scope;
              $(`input[name="hve-scope"][value="${response.data.scope}"]`).prop(
                "checked",
                true,
              );
            }

            if (response.data.priority) {
              this.state.currentPriority = response.data.priority;
              $("#hve-priority").val(response.data.priority);
            }
          }
        },
        complete: () => {
          this.hideLoading();
        },
      });
    },

    /**
     * Populate hook info display
     */
    populateHookInfo: function (data) {
      this.cache.$hookInfo
        .find(".hve-hook-name")
        .text(data.name || this.state.selectedHook);
      this.cache.$hookInfo.find(".hve-hook-type").text(data.type || "action");
      this.cache.$hookInfo
        .find(".hve-hook-source")
        .text(data.source || "unknown");
      this.cache.$hookInfo
        .find(".hve-hook-callbacks")
        .text(data.callbacks || 0);

      const badge = this.cache.$hookInfo.find(".hve-hook-badge");
      badge.text(data.type || "action");
    },

    /**
     * Populate editors with content
     */
    populateEditors: function (content) {
      if (content) {
        this.cache.$htmlEditor.val(content);
        this.cache.$shortcodeEditor.val(content);

        if (wp.editor && wp.editor.initialize) {
          wp.editor.initialize("hve-visual-editor", {
            tinymce: {
              wpautop: true,
              plugins: "paste,lists,link",
              toolbar1: "bold,italic,bullist,numlist,link",
            },
          });

          setTimeout(() => {
            if (tinymce.get("hve-visual-editor")) {
              tinymce.get("hve-visual-editor").setContent(content);
            }
          }, 100);
        }
      }
    },

    /**
     * Switch editor tabs
     */
    switchTab: function (e) {
      e.preventDefault();

      const $tab = $(e.currentTarget);
      const tabName = $tab.data("tab");

      this.cache.$tabs.removeClass("active");
      $tab.addClass("active");

      $(".hve-editor-pane").removeClass("active");
      $(`.hve-editor-pane[data-pane="${tabName}"]`).addClass("active");
    },

    /**
     * Handle content changes
     */
    handleContentChange: function () {
      this.state.isDirty = true;

      if (this.state.isPreviewMode) {
        clearTimeout(this.previewTimeout);
        this.previewTimeout = setTimeout(() => {
          this.updatePreview();
        }, 500);
      }
    },

    /**
     * Handle scope change
     */
    handleScopeChange: function (e) {
      const scope = $(e.target).val();
      this.state.currentScope = scope;

      if (scope === "post-type") {
        $(".hve-post-type-selector").slideDown();
      } else {
        $(".hve-post-type-selector").slideUp();
      }

      this.state.isDirty = true;
    },

    /**
     * Handle priority preset buttons
     */
    handlePriorityPreset: function (e) {
      e.preventDefault();

      const $btn = $(e.currentTarget);
      const priority = $btn.data("priority");

      $(".hve-preset-btn").removeClass("active");
      $btn.addClass("active");

      $("#hve-priority").val(priority);
      this.state.currentPriority = priority;
      this.state.isDirty = true;
    },

    /**
     * Handle priority input change
     */
    handlePriorityChange: function (e) {
      const priority = $(e.target).val();
      this.state.currentPriority = priority;
      this.state.isDirty = true;

      $(".hve-preset-btn").removeClass("active");
      $(`.hve-preset-btn[data-priority="${priority}"]`).addClass("active");
    },

    /**
     * Save changes
     */
    saveChanges: function (e) {
      e.preventDefault();

      if (!this.state.selectedHook) {
        this.showNotice("Please select a hook first", "error");
        return;
      }

      let content = "";
      const activePane = $(".hve-editor-pane.active").data("pane");

      if (activePane === "visual" && tinymce.get("hve-visual-editor")) {
        content = tinymce.get("hve-visual-editor").getContent();
      } else if (activePane === "html") {
        content = this.cache.$htmlEditor.val();
      } else {
        content = this.cache.$shortcodeEditor.val();
      }

      this.showLoading();

      const data = {
        action: "hve_save_hook_content",
        nonce: this.config.nonce,
        hook: this.state.selectedHook,
        content: content,
        scope: this.state.currentScope,
        priority: this.state.currentPriority,
        post_id: this.config.postId,
      };

      if (this.state.currentScope === "post-type") {
        data.post_type = $("#hve-post-type-select").val();
      }

      $.ajax({
        url: this.config.ajaxUrl,
        type: "POST",
        data: data,
        success: (response) => {
          if (response.success) {
            this.showNotice("Changes saved successfully!", "success");
            this.state.isDirty = false;
            this.refreshPreview();
          } else {
            this.showNotice(response.data.message, "error");
          }
        },
        error: (xhr, status, error) => {
          this.showNotice("Failed to save: " + error, "error");
        },
        complete: () => {
          this.hideLoading();
        },
      });
    },

    /**
     * Toggle preview mode
     */
    togglePreview: function (e) {
      e.preventDefault();

      this.state.isPreviewMode = !this.state.isPreviewMode;

      if (this.state.isPreviewMode) {
        this.cache.$previewBtn.addClass("active").text("Preview On");
        this.updatePreview();
      } else {
        this.cache.$previewBtn.removeClass("active").text("Preview");
      }
    },

    /**
     * Update preview
     */
    updatePreview: function () {
      if (!this.state.selectedHook) return;

      const content = this.getActiveEditorContent();

      const previewWindow = this.cache.$previewFrame[0].contentWindow;
      previewWindow.postMessage(
        {
          type: "hve_update_hook",
          hook: this.state.selectedHook,
          content: content,
        },
        "*",
      );
    },

    /**
     * Get active editor content
     */
    getActiveEditorContent: function () {
      const activePane = $(".hve-editor-pane.active").data("pane");

      if (activePane === "visual" && tinymce.get("hve-visual-editor")) {
        return tinymce.get("hve-visual-editor").getContent();
      } else if (activePane === "html") {
        return this.cache.$htmlEditor.val();
      } else {
        return this.cache.$shortcodeEditor.val();
      }
    },

    /**
     * Highlight hook in preview
     */
    highlightHook: function (hookName) {
      const previewWindow = this.cache.$previewFrame[0].contentWindow;
      previewWindow.postMessage(
        {
          type: "hve_highlight_hook",
          hook: hookName,
        },
        "*",
      );
    },

    /**
     * Refresh preview iframe
     */
    refreshPreview: function () {
      this.cache.$previewFrame[0].contentWindow.location.reload();
    },

    /**
     * Clear content
     */
    clearContent: function (e) {
      e.preventDefault();

      if (!confirm("Are you sure you want to clear this hook content?")) {
        return;
      }

      this.cache.$htmlEditor.val("");
      this.cache.$shortcodeEditor.val("");

      if (tinymce.get("hve-visual-editor")) {
        tinymce.get("hve-visual-editor").setContent("");
      }

      this.state.isDirty = true;
    },

    /**
     * Close editor
     */
    closeEditor: function (e) {
      e.preventDefault();

      if (this.state.isDirty) {
        if (
          !confirm("You have unsaved changes. Are you sure you want to close?")
        ) {
          return;
        }
      }

      window.location.href = this.config.currentUrl;
    },

    /**
     * Handle keyboard shortcuts
     */
    handleKeyboard: function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key === "s") {
        e.preventDefault();
        this.cache.$saveBtn.trigger("click");
      }

      if (e.key === "Escape") {
        this.closeEditor(e);
      }
    },

    /**
     * Handle before unload
     */
    handleBeforeUnload: function (e) {
      if (this.state.isDirty) {
        e.preventDefault();
        e.returnValue = "";
        return "";
      }
    },

    /**
     * Setup preview frame
     */
    setupPreview: function () {
      window.addEventListener("message", (e) => {
        if (e.data.type === "hve_preview_ready") {
          console.log("Preview frame ready");
        }
      });
    },

    /**
     * Initialize autosave
     */
    initAutoSave: function () {
      setInterval(() => {
        if (this.state.isDirty && this.state.selectedHook) {
          this.autoSave();
        }
      }, 60000);
    },

    /**
     * Auto-save draft
     */
    autoSave: function () {
      console.log("Auto-saving...");
    },

    /**
     * Show loading overlay
     */
    showLoading: function () {
      this.cache.$loadingOverlay.fadeIn(200);
    },

    /**
     * Hide loading overlay
     */
    hideLoading: function () {
      this.cache.$loadingOverlay.fadeOut(200);
    },

    /**
     * Show notification
     */
    showNotice: function (message, type = "info") {
      const $notice = $("<div>")
        .addClass(`hve-notice hve-notice-${type}`)
        .text(message)
        .appendTo("body");

      setTimeout(() => {
        $notice.fadeOut(300, function () {
          $(this).remove();
        });
      }, 3000);
    },

    /**
     * Show error
     */
    showError: function (message) {
      this.showNotice(message, "error");
    },
  };

  $(document).ready(function () {
    HVE_Editor.init();
  });
})(jQuery);
