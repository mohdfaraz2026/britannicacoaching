(function ($) {
    var form = $("#signup-form");
    $(".panel").on("show.bs.collapse", function (e) {
        $(this).addClass("active");
    });
    $(".panel").on("hide.bs.collapse", function (e) {
        $(this).removeClass("active");
    });
    jQuery.extend(jQuery.validator.messages, { required: "", remote: "", email: "", url: "", date: "", dateISO: "", number: "", digits: "", creditcard: "", equalTo: "" });
    $.dobPicker({ daySelector: "#birth_date", monthSelector: "#birth_month", yearSelector: "#birth_year", dayDefault: "DD", monthDefault: "MM", yearDefault: "YYYY", minimumAge: 0, maximumAge: 120 });
    $("#national").parent().append('<ul id="newnational" class="select-list" name="national"></ul>');
    $("#national option").each(function () {
        var background = $(this).data("url");
        $("#newnational").append('<li value="' + $(this).val() + '"><img src="' + background + '" alt="">' + $(this).text() + "</li>");
    });
    $("#national").remove();
    $("#newnational").attr("id", "national");
    $("#national li").first().addClass("init");
    $("#national").on("click", ".init", function () {
        $(this).closest("#national").children("li:not(.init)").toggle();
    });
    var allOptions = $("#national").children("li:not(.init)");
    $("#national").on("click", "li:not(.init)", function () {
        allOptions.removeClass("selected");
        $(this).addClass("selected");
        $("#national").children(".init").html($(this).html());
        allOptions.toggle();
    });
	
	
	
	$("#national2").parent().append('<ul id="newnational" class="select-list" name="national2"></ul>');
    $("#national2 option").each(function () {
        var background = $(this).data("url");
        $("#newnational").append('<li value="' + $(this).val() + '"><img src="' + background + '" alt="">' + $(this).text() + "</li>");
    });
    $("#national2").remove();
    $("#newnational").attr("id", "national2");
    $("#national2 li").first().addClass("init");
    $("#national2").on("click", ".init", function () {
        $(this).closest("#national2").children("li:not(.init)").toggle();
    });
    var allOptions = $("#national2").children("li:not(.init)");
    $("#national2").on("click", "li:not(.init)", function () {
        allOptions.removeClass("selected");
        $(this).addClass("selected");
        $("#national2").children(".init").html($(this).html());
        allOptions.toggle();
    });
	
	
		
	
	$("#national3").parent().append('<ul id="newnational" class="select-list" name="national3"></ul>');
    $("#national3 option").each(function () {
        var background = $(this).data("url");
        $("#newnational").append('<li value="' + $(this).val() + '"><img src="' + background + '" alt="">' + $(this).text() + "</li>");
    });
    $("#national3").remove();
    $("#newnational").attr("id", "national3");
    $("#national3 li").first().addClass("init");
    $("#national3").on("click", ".init", function () {
        $(this).closest("#national3").children("li:not(.init)").toggle();
    });
    var allOptions = $("#national3").children("li:not(.init)");
    $("#national3").on("click", "li:not(.init)", function () {
        allOptions.removeClass("selected");
        $(this).addClass("selected");
        $("#national3").children(".init").html($(this).html());
        allOptions.toggle();
    });
	
	
	
	
	
	
	
})(jQuery);
