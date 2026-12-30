/* Mautic loads a contact without loading the page again, so the panel is drawn when it arrives. */
(function ($) {
  function draw() {
    document.querySelectorAll("[data-automatio-desk]").forEach(function (desk) {
      desk.automatioHeaders = function () {
        return { "X-CSRF-Token": window.mauticAjaxCsrf || "" };
      };
    });
    window.AutomatioDesk.all();
  }

  $(document).on("ajaxComplete", draw);
  $(draw);

  $(document).on("click", ".automatio-research-take", function () {
    var box = this.parentNode.querySelector(".automatio-desk__text");
    if (!box || box.disabled) return;
    box.value = box.value.trim() + "\n\n" + this.getAttribute("data-text");
    box.rows = 6;
    box.focus();
    box.setSelectionRange(0, 0);
  });

  // "Show the note" opens the contact again with the tab "Notes" in front.
  $(function () {
    var tab = location.hash === "#notes-container" && document.querySelector('a[href="#notes-container"]');
    if (tab) tab.click();
  });
})(window.mQuery || window.jQuery);
