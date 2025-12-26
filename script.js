

function showDorms(school) {
    window.location.href = "?school=" + school;
}

function openPopup(dormId, dcTro, availability, button) {
    document.getElementById('popup').style.display = 'block';
    document.getElementById('dcTro').value = dcTro;
    document.querySelector('input[name="area"]').value = dcTro;

    // Lấy chuỗi giá từ data-gia của nút vừa click
    let gia_chuoi = button.getAttribute('data-gia');
    let select = document.querySelector('select[name="gia"]');

    // Reset select về mặc định
    select.innerHTML = '<option value="">-- Chọn mức giá mong muốn --</option>';

    if (gia_chuoi) {
        let ds_gia = gia_chuoi.split(',');
        let so_gia = ds_gia.length;

        for (let i = 0; i < so_gia; i++) {
            let g = ds_gia[i].trim();
            if (g) {
                let opt = document.createElement('option');
                opt.value = g;
                opt.textContent = g + ' VND/tháng';
                select.appendChild(opt);
            }
        }
    }
}

function closePopup() {
    document.getElementById('popup').style.display = 'none';
}

function submitContact() {
    var form = document.getElementById('contactForm');
    var status = document.getElementById('status');

    // Kiểm tra HTML5 required
    if (!form.checkValidity()) {
        status.innerHTML = '<p style="color:red;">Vui lòng điền đầy đủ Họ tên, Số điện thoại và chọn Giá.</p>';
        return;
    }

    // Gửi AJAX
    var data = new FormData(form);
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "contact.php", true);
    xhr.onload = function () {
        if (xhr.responseText.trim() === "success") {
            status.innerHTML = '<p style="color:green;">Liên hệ thành công! Chúng tôi sẽ sớm liên hệ với bạn. Trận trọng Cảm ơn</p>';
            setTimeout(closePopup, 2000);
        } else {
            status.innerHTML = '<p style="color:red;">Có lỗi xảy ra, vui lòng thử lại.</p>';
        }
    };
    xhr.send(data);
}


function closeDatLichPopup() {
    document.getElementById('datLichPopup').style.display = 'none';
}
