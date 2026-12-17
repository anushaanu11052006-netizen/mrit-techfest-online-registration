// Browser-side validation with jQuery. register.php repeats every check.
$(function () {
  $("#regform").on("submit", function (event) {
    let ok = true;

    function problem(id, message) {
      $("#" + id + "-error").text(message);
      $("#" + id).toggleClass("bad", message !== "");
      if (message !== "") ok = false;
    }

    const name = $("#name").val().trim();
    problem("name", name.length >= 3 ? "" : "Enter your full name (at least 3 characters).");

    const usn = $("#usn").val().trim().toUpperCase();
    problem("usn", /^4MU\d{2}[A-Z]{2}\d{3}$/.test(usn) ? "" : "Enter a USN like 4MU24CS019.");

    const email = $("#email").val().trim();
    problem("email", /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? "" : "Enter a valid email address.");

    const phone = $("#phone").val().trim();
    problem("phone", /^[6-9]\d{9}$/.test(phone) ? "" : "Enter a 10-digit mobile number starting with 6, 7, 8 or 9.");

    problem("branch", $("#branch").val() !== "" ? "" : "Choose your branch.");
    problem("year", $("input[name='year']:checked").length === 1 ? "" : "Choose your year of study.");
    problem("events", $("input[name='events[]']:checked").length > 0 ? "" : "Choose at least one event.");
    problem("agree", $("#agree").is(":checked") ? "" : "Please accept the Techfest rules.");

    if (!ok) event.preventDefault();
  });

  $("#regform").on("reset", function () {
    window.setTimeout(function () {
      $(".error").text("");
      $("input, select").removeClass("bad");
    }, 0);
  });
});
