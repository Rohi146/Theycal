document.addEventListener("DOMContentLoaded", load);

let quillBlog = null;
let quillEditBlog = null;

function load() {
    if (!$("#blogDescription").length && !$("#editBlogDescription").length) {
        return;
    }

    quillBlog = new Quill('#blogDescription', {
        theme: 'snow',
        placeholder: Lang.get("js.blog_description"),
        modules: {
            toolbar: {
                container: [
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    ['bold', 'underline'],
                    [{ 'color': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    [{ 'indent': '-1' }, { 'indent': '+1' }],
                    ['link', 'image', 'video'],
                    ['code-block'],
                    ['clean'],
                    [{ 'help': 'help' }]
                ],
                handlers: {
                    image: function () {
                        quillImageHandler(quillBlog);
                    }
                }
            }
        }
    });

    quillEditBlog = new Quill('#editBlogDescription', {
        theme: 'snow',
        placeholder: Lang.get("js.blog_description"),
        modules: {
            toolbar: {
                container: [
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    ['bold', 'underline'],
                    [{ 'color': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    [{ 'indent': '-1' }, { 'indent': '+1' }],
                    ['link', 'image', 'video'],
                    ['code-block'],
                    ['clean'],
                    [{ 'help': 'help' }]
                ],
                handlers: {
                    image: function () {
                        quillImageHandler(quillEditBlog);
                    }
                }
            }
        }
    });

    quillBlog.on('text-change', function () {
        document.getElementById('blogDescriptionHidden').value = quillBlog.root.innerHTML;
    });

    quillEditBlog.on('text-change', function () {
        document.getElementById('editBlogDescriptionHidden').value = quillEditBlog.root.innerHTML;
    });

    // Custom image handler for Quill
    function quillImageHandler(quill) {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();

        input.onchange = function () {
            const file = input.files[0];
            if (file) {
                const formData = new FormData();
                formData.append('image', file);
                formData.append('vcard_id', document.querySelector('input[name="vcard_id"]').value); // Pass vcard_id

                $.ajax({
                    url: route('vcard.blog.upload-editor-image'),
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response.success) {
                            const range = quill.getSelection();
                            quill.insertEmbed(range.index, 'image', response.data.url);
                        } else {
                            displayErrorMessage(response.message || 'Failed to upload image');
                        }
                    },
                    error: function (error) {
                        displayErrorMessage(error.responseJSON.message || 'Failed to upload image');
                    }
                });
            }
        };
    }
}

listenClick("#addBlogBtn", function () {
    $("#addBlogModal").modal("show");
    if (quillBlog) {
        quillBlog.root.innerHTML = '';
    }
});

listenSubmit("#addBlogForm", function (e) {
    e.preventDefault();
    var descriptionContent = document.getElementById('blogDescriptionHidden').value;
    var plainText = $("<div>").html(descriptionContent).text().trim();

    if (plainText.length === 0) {
        displayErrorMessage(Lang.get("js.the_description_field_is_required"));
        return false;
    }

    $("#blogSave").prop("disabled", true);
    $.ajax({
        url: route("vcard.blog.store"),
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function (result) {
            if (result.success) {
                displaySuccessMessage(result.message);
                $("#addBlogModal").modal("hide");
                Livewire.dispatch("refresh");
                $("#blogSave").prop("disabled", false);
            }
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message);
            $("#blogSave").prop("disabled", false);
        },
    });
});

listenClick(".blog-edit-btn", function (event) {
    let vcardBlogId = $(event.currentTarget).data("id");
    editVcardBlogRenderData(vcardBlogId);
});

let blogIconUrl = "";

function editVcardBlogRenderData(id) {
    $.ajax({
        url: route("vcard.blog.edit", id),
        type: "GET",
        success: function (result) {
            if (result.success) {
                $("#blogId").val(result.data.id);
                $("#editTitle").val(result.data.title);
                $("#editSlug").val(result.data.slug);
                if (quillEditBlog) {
                    quillEditBlog.root.innerHTML = result.data.description || '';
                }
                $("#editBlogPreview").css("background-image", 'url("' + result.data.blog_icon + '")');
                $("#editBlogModal").modal("show");
                blogIconUrl = result.data.blog_icon;
            }
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message);
        },
    });
}

listenClick(".cancel-edit-blog", function () {
    $("#editBlogPreview").attr("src", blogIconUrl);
});

listenSubmit("#editBlogForm", function (event) {
    event.preventDefault();
    var descriptionContent = document.getElementById('editBlogDescriptionHidden').value;
    var plainText = $("<div>").html(descriptionContent).text().trim();

    if (plainText.length === 0) {
        displayErrorMessage(Lang.get("js.the_description_field_is_required"));
        return false;
    }

    let vcardBlogeId = $("#blogId").val();
    $.ajax({
        url: route("vcard.blog.update", vcardBlogeId),
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function (result) {
            if (result.success) {
                displaySuccessMessage(result.message);
                $("#editBlogModal").modal("hide");
                Livewire.dispatch("refresh");
                $(".cancel-edit-blog").hide();
            }
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message);
        },
    });
});

listenClick(".vcard-blog-delete-btn", function (event) {
    let recordId = $(event.currentTarget).attr("data-id");
    deleteItem(route("vcard.blog.destroy", recordId), Lang.get("js.blog"));
});

listenClick(".blog-view-btn", function (e) {
    var a, t = $(e.currentTarget).attr("data-id");
    a = t;
    $.ajax({
        url: route("vcard.blog.edit", a),
        type: "GET",
        success: function (e) {
            if (e.success) {
                $("#showTitle").html(e.data.title);
                var a = document.createElement("textarea");
                a.innerHTML = e.data.description;
                $("#showDesc").html(a.value);
                $("#showBlogIcon").css("background-image", 'url("' + e.data.blog_icon + '")');
                $("#showBlogModal").modal("show");
            }
        },
        error: function (e) {
            displayErrorMessage(e.responseJSON.message);
        },
    });
});

function vcardBlogRenderDataShow(id) {
    $.ajax({
        url: route("vcard.blog.edit", id),
        type: "GET",
        success: function (result) {
            if (result.success) {
                $("#showTitle").html(result.data.title);
                let element = document.createElement("textarea");
                element.innerHTML = result.data.description;
                $("#showDesc").html(element.value);
                $("#showBlogIcon").css("background-image", 'url("' + result.data.blog_icon + '")');
                $("#showBlogModal").modal("show");
            }
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message);
        },
    });
}

listenHiddenBsModal("#addBlogModal", function () {
    $("#addBlogForm")[0].reset();
    $("#blogPreview").css("background-image", "url(" + defaultGalleryUrl + ")");
    $(".cancel-blog").hide();
    if (quillBlog) {
        quillBlog.root.innerHTML = '';
    }
});

listenHiddenBsModal("#editBlogModal", function () {
    $(".cancel-edit-blog").hide();
    if (quillEditBlog) {
        quillEditBlog.root.innerHTML = '';
    }
});