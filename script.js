$(function () {
  var $form = $("#reg-form");
  var $result = $("#result");

  $form.on("submit", function (e) {
    e.preventDefault();
    var $btn = $form.find("button").prop("disabled", true);

    // Send the form to PHP without reloading the page
    $.post("submit.php", $form.serialize())
      .done(function (html) {
        $form.hide();
        $result.html(html).hide().fadeIn();
      })
      .fail(function (xhr) {
        $result.html(xhr.responseText || '<p class="error">Could not submit. Please try again.</p>');
      })
      .always(function () {
        $btn.prop("disabled", false);
      });
  });

  // "Register another" button inside the PHP response
  $result.on("click", "#again", function () {
    $form[0].reset();
    $result.empty();
    $form.show();
  });
});
