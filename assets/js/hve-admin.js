/**
 * Hook Visual Editor - Admin Scripts
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

(function ($) {
  "use strict";

  /**
   * Admin functionality
   */
  const HVE_Admin = {
    /**
     * Initialize
     */
    init: function () {
      this.bindEvents();
    },

    /**
     * Bind events
     */
    bindEvents: function () {
      // Add any admin-specific events here
      $(document).on(
        "click",
        ".hve-admin-bar-link",
        this.handleAdminBarClick.bind(this),
      );
    },

    /**
     * Handle admin bar click
     */
    handleAdminBarClick: function (e) {
      e.preventDefault();

      const url = $(e.currentTarget).attr("href");
      window.open(url, "_blank");
    },
  };

  $(document).ready(function () {
    HVE_Admin.init();
  });
})(jQuery);
