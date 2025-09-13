$(document).ready(function () {
  // Original star logic preserved, with added console for debugging if needed
  const star = $(".review");
  let ratedIndex = parseInt($("#rating").val()) || 0;

  function setStarColor(max) {
    star.css("color", "#d1d5db");
    for (let i = 0; i < max; i++) {
      $(star[i]).css("color", "#FDD835");
    }
  }

  function resetColor() {
    star.css("color", "#d1d5db");
  }

  if (ratedIndex > 0) {
    setStarColor(ratedIndex);
  }

  star.on("click", function () {
    ratedIndex = parseInt($(this).data("index"));
    $("#rating").val(ratedIndex);
    setStarColor(ratedIndex);
  });

  star.on("mouseover", function () {
    let current = parseInt($(this).data("index"));
    setStarColor(current);
  });

  star.on("mouseleave", function () {
    if (ratedIndex > 0) {
      setStarColor(ratedIndex);
    } else {
      resetColor();
    }
  });

  // Tab functionality (Bootstrap handles most, but ensure smooth show/hide)
  $("#agencyTab a").on("click", function (e) {
    e.preventDefault();
    $(this).tab("show");
  });
});
