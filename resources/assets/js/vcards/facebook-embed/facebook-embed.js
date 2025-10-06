$(document).ready(function () {
    $("#editTypeId").select2({
        dropdownParent: $("#editFacebookEmbedModal"),
    });
});

listenClick("#addFacebookBtn", function () {
    console.log("Add button clicked");
    $("#addFacebookModal").modal("show");
});

listenHiddenBsModal("#addFacebookModal", function (e) {
    console.log("Add modal hidden");
    $("#addFacebookForm")[0].reset();
    $("#typeId").val(null).trigger("change");
    $("#typeId").select2();
});

listenSubmit("#addFacebookForm", function (e) {
    console.log("Add form submitted");
    e.preventDefault();
    $("#FacebookEmbedSave").prop("disabled", true);
    $.ajax({
        url: route("facebook-embed.store"),
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function (result) {
            console.log("Success:", result);
            if (result.success) {
                displaySuccessMessage(result.message);
                $("#addFacebookModal").modal("hide");
                $("#addFacebookForm").trigger("reset");
                $("#FacebookEmbedSave").prop("disabled", false);
                Livewire.dispatch("refresh");
            }
        },
        error: function (result) {
            console.log("Error:", result);
            displayErrorMessage(result.responseJSON.message);
            $("#FacebookEmbedSave").prop("disabled", false);
        },
    });
});

listenClick(".facebookembed-edit-btn", function (event) {
    console.log("Edit button clicked");
    let facebookId = $(event.currentTarget).attr("data-id");
    editFacebookRenderData(facebookId);
});

function editFacebookRenderData(id) {
    $.ajax({
        url: route("facebook-embed.edit", id),
        type: "GET",
        success: function (result) {
            console.log("Edit data fetched:", result);
            if (result.success && result.data) {
                $("#editTypeId").val(result.data.type).trigger("change.select2");
                $("#editEmbedtag").val(result.data.embedtag);
                $("#editVcard").val(result.data.vcard_id);
                $("#editEmbedId").val(result.data.id);
                $("#editFacebookEmbedModal").modal("show");
            } else {
                console.log("No data found in response");
                displayErrorMessage("No data found for this embed.");
            }
        },
        error: function (result) {
            console.log("Edit error:", result);
            displayErrorMessage(result.responseJSON?.message || "Failed to fetch embed data.");
        },
    });
}

listenHiddenBsModal("#editFacebookEmbedModal", function (e) {
    console.log("Edit modal hidden");
    $("#EditFacebookForm")[0].reset();
    $("#editTypeId").val(null).trigger("change.select2");
})

listenSubmit("#EditFacebookForm", function (event) {
    console.log("Edit form submitted");
    event.preventDefault();
    $("#editFacebookEmbedSave").prop("disabled", true);
    let embedId = $("#editEmbedId").val();
    console.log("Updating embed with ID:", embedId); // Add this log
    $.ajax({
        url: route("facebook-embed.update", embedId),
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function (result) {
            console.log("Success:", result);
            if (result.success) {
                displaySuccessMessage(result.message);
                $("#editFacebookEmbedModal").modal("hide");
                $("#EditFacebookForm").trigger("reset");
                $("#editFacebookEmbedSave").prop("disabled", false);
                Livewire.dispatch("refresh");
            }
        },
        error: function (result) {
            console.log("Error:", result);
            $("#editFacebookEmbedSave").prop("disabled", false);
            displayErrorMessage(result.responseJSON.message);
        },
    });
});

listenClick(".facebookembed-delete-btn", function (event) {
    console.log("Delete button clicked");
    let recordId = $(event.currentTarget).attr("data-id");
    console.log(recordId);
    deleteItem(route("facebook-embed.destroy", recordId), Lang.get("js.embedtag"));
});

listenClick("#facebookEmbedGuideBtn", function () {
    console.log("Guide button clicked");
    $("#facebookEmbedGuideModal").modal("show");
});