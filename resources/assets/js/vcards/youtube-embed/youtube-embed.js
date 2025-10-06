const Lang = require("lang.js");


listenClick("#addYoutubeBtn", function () {
    $("#addYoutubeModal").modal("show");
});

listenHiddenBsModal("#addYoutubeModal", function (e) {
    $("#addYoutubeForm")[0].reset();
    $("#typeId").val(null).trigger("change");
});

listenSubmit("#addYoutubeForm", function (e) {
    e.preventDefault();

    $("#YouTubeEmbedSave").prop("disabled", true);
    $.ajax({
        url: route("youtube-embed.store"),
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function (result) {
            if (result.success) {
                displaySuccessMessage(result.message);
                $("#addYoutubeModal").modal("hide");
                $("#addYoutubeForm").trigger("reset");
                $("#YouTubeEmbedSave").prop("disabled", false);
                Livewire.dispatch("refresh");
            }
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message);
            $("#YouTubeEmbedSave").prop("disabled", false);
        },
    });
});

listenClick(".youtubeembed-edit-btn", function (event) {
    let youtubeId = $(event.currentTarget).attr("data-id");
    editYoutubeRenderData(youtubeId);
});

function editYoutubeRenderData(id) {
    $.ajax({
        url: route("youtube-embed.edit", id),
        type: "GET",
        success: function (result) {
            if (result.success) {
                $("#editTypeId").val(result.data.type).trigger("change");
                $("#editEmbedtag").val(result.data.embedtag);
                $("#editVcard").val(result.data.vcard_id);
                $("#editEmbedId").val(result.data.id);
                $("#editYoutubeEmbedModal").modal("show");
            }
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message);
        },
    });
}

listenSubmit("#EditYoutubeForm", function (event) {
    event.preventDefault();

    $("#editYouTubeEmbedSave").prop("disabled", true);
    let embedId = $("#editEmbedId").val();
    $.ajax({
        url: route("youtube-embed.update", embedId),
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function (result) {
            if (result.success) {
                displaySuccessMessage(result.message);
                $("#editYoutubeEmbedModal").modal("hide");
                $("#EditYoutubeForm").trigger("reset");
                $("#editYouTubeEmbedSave").prop("disabled", false);
                Livewire.dispatch("refresh");
            }
        },
        error: function (result) {
            $("#editYouTubeEmbedSave").prop("disabled", false);
            displayErrorMessage(result.responseJSON.message);
        },
    });
});

listenClick(".youtubeembed-delete-btn", function (event) {
    let recordId = $(event.currentTarget).attr("data-id");
   deleteItem(
    route("youtube-embed.destroy", recordId),
    Lang.get("js.embedtag"),
   )
});


listenClick("#youtubeEmbedGuideBtn", function () {
    $("#youtubeEmbedGuideModal").modal("show");
});