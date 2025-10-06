"use strict";
let intl; // Global scope for intlTelInput instance

$(document).ready(function () {
    $('[data-toggle="password"]').each(function () {
        var input = $(this);
        var eye_btn = $(this).parent().find(".input-icon");
        eye_btn.css("cursor", "pointer").addClass("input-password-hide");
        eye_btn.on("click", function () {
            if (eye_btn.hasClass("input-password-hide")) {
                eye_btn.removeClass("input-password-hide").addClass("input-password-show");
                eye_btn.find(".bi").removeClass("bi-eye-slash-fill").addClass("bi-eye-fill");
                input.attr("type", "text");
            } else {
                eye_btn.removeClass("input-password-show").addClass("input-password-hide");
                eye_btn.find(".bi").removeClass("bi-eye-fill").addClass("bi-eye-slash-fill");
                input.attr("type", "password");
            }
        });
    });

    if (!$("#phoneNumber").length) {
        return false;
    }

    let input = document.querySelector("#phoneNumber"),
        errorMsg = document.querySelector("#error-msg"),
        validMsg = document.querySelector("#valid-msg");

    let errorMap = [
        Lang.get("js.invalid_number"),
        Lang.get("js.invalid_country_number"),
        Lang.get("js.too_short"),
        Lang.get("js.too_long"),
        Lang.get("js.invalid_number"),
        Lang.get("js.invalid_number"),
    ];

    intl = window.intlTelInput(input, {
        initialCountry: defaultCountryCodeValue,
        separateDialCode: true,
        geoIpLookup: function (success, failure) {
            $.get("https://ipinfo.io", function () {}, "jsonp").always(function (resp) {
                var countryCode = resp && resp.country ? resp.country : "";
                success(countryCode);
            });
        },
        utilsScript: "/describe/public/assets/js/inttel/js/utils.min.js", // Local path
        // Fallback CDN if local fails
        // utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.min.js",
    });

    let reset = function () {
        input.classList.remove("error");
        errorMsg.innerHTML = "";
        errorMsg.classList.add("d-none");
        validMsg.classList.add("d-none");
    };

    if (mobileValidation == 1) {
        input.addEventListener("blur", function () {
            reset();
            if (input.value.trim()) {
                if (intl.isValidNumber()) {
                    validMsg.classList.remove("d-none");
                } else {
                    input.classList.add("error");
                    var errorCode = intl.getValidationError();
                    errorMsg.innerHTML = errorMap[errorCode] || Lang.get("js.invalid_number");
                    errorMsg.classList.remove("d-none");
                }
            }
        });
    }

    input.addEventListener("change", reset);
    input.addEventListener("keyup", reset);

    if (typeof phoneNo != "undefined" && phoneNo !== "") {
        setTimeout(function () {
            $("#phoneNumber").trigger("change");
        }, 500);
    }

    $("#phoneNumber").on("countrychange", function () {
        let getCode = intl.selectedCountryData.dialCode;
        $("#prefix_code").val(getCode);
        console.log("Country Changed to:", intl.selectedCountryData.iso2, "Dial Code:", getCode, "Prefix Code Value:", $("#prefix_code").val());
        let phoneNumber = $(this).val().replace(/-/g, "");
        $(this).val(phoneNumber);
    }).on("change", function () {
        let getCode = intl.selectedCountryData.dialCode;
        console.log("Change Event - Dial Code:", getCode);
        $("#prefix_code").val(getCode);
    });

    let getCode = intl.selectedCountryData.dialCode;
    $("#prefix_code").val(getCode);
    console.log("Initial Prefix Code:", $("#prefix_code").val());

    let getPhoneNumber = $("#phoneNumber").val().replace(/\s/g, "");
    $("#phoneNumber").val(getPhoneNumber);

    $("#phoneNumber").focus();
    $("#phoneNumber").trigger("blur");
});

listenSubmit("#UserRegisterForm", function () {
    console.log("Form Submit - Prefix Code:", $("#prefix_code").val());
    if (mobileValidation == 1 && $("#error-msg").text() !== "") {
        $("#phoneNumber").focus();
        return false;
    }
    if ($("#privacyPolicyCheckbox").prop("checked") == false) {
        displayErrorMessage(Lang.get("js.agree_term"));
        return false;
    }
});

listenKeyup("#email", function () {
    let email = $(this).val();
    $.ajax({
        url: route('check.email', email),
        type: "GET",
        success: function (result) {
            if (result.success) {
                $("#email-error-msg").text("");
            } else {
                $("#email-error-msg").text(Lang.get("js.check_email"));
            }
        },
    });
});