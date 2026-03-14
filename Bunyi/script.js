$(document).ready(function () {
    $("#table-information").DataTable();
});

function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#preview, #editpreview').attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

$(document).on('click', '#btnDelete', function (e) {
    e.preventDefault();
    var data_id = $(this).val();

    if (confirm("Are you sure to delete this item?")) {
        $.ajax({
            type: "POST",
            url: "action.php",
            data: {
                'delete_data': true,
                'data_id': data_id
            },
            success: function (response) {
                var res = JSON.parse(response);
                if (res.status == 200) {
                    Swal.fire({
                        title: "Deleted!",
                        text: res.message,
                        icon: "success"
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    alert(res.message);
                }
            }
        });
    }
});

$(document).on('submit', '#insert_data', function (e) {
    e.preventDefault();

    var formData = new FormData(this);
    formData.append("save_data", true);

    $.ajax({
        type: "POST",
        url: "action.php",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            var res = JSON.parse(response);
            if (res.status == 200) {
                Swal.fire({
                    title: "Success",
                    text: res.message,
                    icon: "success"
                }).then(() => {
                    location.reload();
                });
            } else {
                alert(res.message);
            }
        }
    });
});

$(document).on('click', '#btnEdit', function () {
    var id = $(this).val();

    $.ajax({
        type: "GET",
        url: "action.php?id=" + id,
        success: function (response) {
            var res = JSON.parse(response);
            if (res.status == 200) {
                $('#id').val(res.data.id);
                $('#editfullname').val(res.data.name);
                $('#editemail').val(res.data.email);
                $('#editphone').val(res.data.phone);
                $('#editaddress').val(res.data.address);
                
                var imgSrc = res.data.image ? 'uploads/' + res.data.image : 'path/to/default.png';
                $('#editpreview').attr('src', imgSrc);
                
                $('#editModal').modal('show');
            }
        }
    });
});

$(document).on('submit', '#edit_form', function (e) {
    e.preventDefault();

    var formData = new FormData(this);
    formData.append("edit_data", true);

    $.ajax({
        type: "POST",
        url: "action.php",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            var res = JSON.parse(response);
            if (res.status == 200){
                Swal.fire({
                    title: "Updated!",
                    text: res.message,
                    icon: "success"
                }).then(() => {
                    location.reload();
                });
            }
            else {
                alert(res.message);
            }
        }
    })
})