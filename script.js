/* ================================
    SLIDER
================================= */

let slides = document.querySelectorAll(".slide");
let dots = document.querySelectorAll(".dot");
let index = 0;

// Kiểm tra xem slides và dots có tồn tại không
if (slides.length > 0 && dots.length > 0) {

    function showSlide(i) {
        slides.forEach(s => s.classList.remove("active"));
        dots.forEach(d => d.classList.remove("active"));
        slides[i].classList.add("active");
        dots[i].classList.add("active");
    }

    function nextSlide() {
        index = (index + 1) % slides.length;
        showSlide(index);
    }

    function prevSlide() {
        index = (index - 1 + slides.length) % slides.length;
        showSlide(index);
    }

    setInterval(nextSlide, 5000);  // Chuyển slide tự động mỗi 5 giây

    dots.forEach((dot, i) => {
        dot.addEventListener("click", () => {
            index = i;
            showSlide(index);  // Cập nhật slide khi click vào dot
        });
    });

    slides.forEach(slide => {
        slide.addEventListener("click", e => {
            let rect = slide.getBoundingClientRect();
            let clickX = e.clientX - rect.left;

            // Click bên trái slide thì quay lại slide trước
            if (clickX < rect.width / 2) prevSlide();
            else nextSlide();  // Click bên phải slide thì chuyển sang slide tiếp theo
        });
    });
}


/* ================================
    MODAL LOGIN / REGISTER
================================= */

// Đảm bảo rằng modal và các phần tử luôn có thể truy cập trong mọi phạm vi
let modal, loginBox, registerBox, openAuth, closeModal, switchToRegister, switchToLogin;

// Chỉ khai báo các phần tử sau khi DOM đã tải xong
document.addEventListener("DOMContentLoaded", function() {
    // Lấy các phần tử modal và các box đăng nhập, đăng ký
    modal = document.getElementById("auth-modal");
    loginBox = document.getElementById("login");
    registerBox = document.getElementById("register");
    openAuth = document.getElementById("open-auth");
    closeModal = document.querySelector(".close");
    switchToRegister = document.getElementById("switch-to-register");
    switchToLogin = document.getElementById("switch-to-login");

    // Kiểm tra và gán sự kiện cho nút "Open Auth"
    if (openAuth) {
        openAuth.onclick = e => {
            e.preventDefault();
            modal.classList.add("active");
            loginBox.classList.add("active");
            registerBox.classList.remove("active");
        };
    } else {
        console.error("Phần tử không tồn tại: openAuth");
    }

    // Kiểm tra và gán sự kiện cho nút "Close Modal"
    if (closeModal) {
        closeModal.onclick = () => {
            modal.classList.remove("active");
        };
    } else {
        console.error("Phần tử không tồn tại: closeModal");
    }

    // Đóng modal nếu người dùng click ngoài modal
    if (modal) {
        window.onclick = e => {
            if (e.target === modal) {
                modal.classList.remove("active");
            }
        };
    } else {
        console.error("Phần tử không tồn tại: modal");
    }

    // Chuyển đến form Đăng Ký
    if (switchToRegister) {
        switchToRegister.addEventListener("click", e => {
            e.preventDefault();
            loginBox.classList.remove("active");
            registerBox.classList.add("active");
        });
    } else {
        console.error("Phần tử không tồn tại: switch-to-register");
    }

    // Chuyển đến form Đăng Nhập
    if (switchToLogin) {
        switchToLogin.addEventListener("click", e => {
            e.preventDefault();
            registerBox.classList.remove("active");
            loginBox.classList.add("active");
        });
    } else {
        console.error("Phần tử không tồn tại: switch-to-login");
    }
});

// Xử lý form đăng nhập (AJAX)
const loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(loginForm);

        fetch("login.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            console.log("LOGIN RESPONSE:", data);

            if (data.status === "success") {
                // Ẩn modal
                modal.classList.remove("active");

                // *** Redirect chuẩn ***
                window.location.href = "index.php";
            } else {
                document.getElementById("loginError").innerText = data.message;
            }
        })
        .catch(err => {
            console.log("Fetch error:", err);
            document.getElementById("loginError").innerText = "Lỗi server!";
        });
    });
}

// Xử lý form đăng ký (AJAX)
const registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(registerForm);

        fetch("register.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                showToast(data.message);

                registerBox.classList.remove("active");
                loginBox.classList.add("active");
            } else {
                document.getElementById("registerError").innerText = data.message;
            }
        })
        .catch(err => console.log("REGISTER ERROR:", err));
    });
}

// Hàm hiển thị thông báo toast
function showToast(message) {
    const toast = document.getElementById("toast");
    const toastMessage = document.getElementById("toastMessage");
    if (toast && toastMessage) {
        toastMessage.textContent = message;
        toast.classList.add("show");

        // Ẩn toast sau 3 giây
        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);
    }
}

function updateMenuUsername(){
    const menuAuth = document.getElementById("menu-auth");
    const username = sessionStorage.getItem("username");
    if(username){
        menuAuth.innerHTML = `<a href="profile.php" id="menu-user">${username}</a>`;
    }
}

// Gọi khi load trang
document.addEventListener("DOMContentLoaded", updateMenuUsername);
// JavaScript để thay đổi hình ảnh chính khi người dùng click vào hình ảnh thu nhỏ
function changeImage(element) {
    var mainImage = document.getElementById('main-image');
    mainImage.src = element.src;
}
document.addEventListener("DOMContentLoaded", function(){

    function formatPrice(num){
        return new Intl.NumberFormat('vi-VN').format(num) + "đ";
    }

    function updateSummary(data){
        document.querySelector("#total-price").textContent = formatPrice(data.totalPrice);
        document.querySelector("#total-discount").textContent = "-" + formatPrice(data.discount);
        document.querySelector("#final-total").textContent = formatPrice(data.finalTotal);
        document.querySelectorAll("#cart-count").forEach(el => el.textContent = data.cartItemCount);
        document.querySelectorAll(".cart-icon-count").forEach(el => el.textContent = data.cartItemCount);
    }

    // Cập nhật số lượng
    document.querySelectorAll('.item-qty').forEach(select => {
        select.addEventListener('change', function(){
            const cartId = this.dataset.cartId;
            const quantity = this.value;

            fetch('update_cart.php',{
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:`cart_id=${cartId}&quantity=${quantity}`
            })
            .then(res=>res.json())
            .then(data=>{
                if(data.status==='success'){
                    updateSummary(data);
                }else{
                    alert(data.msg);
                }
            })
            .catch(err=>console.log(err));
        });
    });

    // Xóa sản phẩm
    document.querySelectorAll('.remove-link').forEach(link=>{
        link.addEventListener('click', function(e){
            e.preventDefault();
            const cartId = this.dataset.cartId;
            const row = this.closest('.cart-item-box');

            fetch('remove_item.php?id=' + cartId)
            .then(res=>res.json())
            .then(data=>{
                if(data.status==='success'){
                    row.remove();
                    updateSummary(data);
                }else{
                    alert(data.msg);
                }
            })
            .catch(err=>console.log(err));
        });
    });

});
const form = document.getElementById('profileForm');
const toast = document.getElementById('toast');

// Hàm hiển thị toast
function showToast(msg, type='success') {
    toast.innerText = msg;
    toast.className = type;
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 3000);
}

// Load tỉnh/quận/xã (demo, bạn thay dữ liệu thật từ DB hoặc API)
const provinces = {
    "Hà Nội": ["Ba Đình","Hoàn Kiếm"],
    "Hồ Chí Minh": ["Quận 1","Quận 3"]
};
const wards = {
    "Ba Đình": ["Phường Phúc Xá","Phường Trúc Bạch"],
    "Hoàn Kiếm": ["Phường Hàng Bạc","Phường Hàng Trống"],
    "Quận 1": ["Phường Bến Nghé","Phường Bến Thành"],
    "Quận 3": ["Phường Võ Thị Sáu","Phường Phạm Ngọc Thạch"]
};

const provinceSelect = document.getElementById('province');
const districtSelect = document.getElementById('district');
const wardSelect = document.getElementById('ward');

for (let p in provinces) {
    let opt = document.createElement('option');
    opt.value = p; opt.innerText = p;
    provinceSelect.appendChild(opt);
}

provinceSelect.addEventListener('change', ()=>{
    districtSelect.innerHTML = '<option value="">Chọn quận/huyện</option>';
    wardSelect.innerHTML = '<option value="">Chọn phường/xã</option>';
    const ds = provinces[provinceSelect.value] || [];
    ds.forEach(d=>{
        let opt = document.createElement('option');
        opt.value=d; opt.innerText=d;
        districtSelect.appendChild(opt);
    });
});

districtSelect.addEventListener('change', ()=>{
    wardSelect.innerHTML = '<option value="">Chọn phường/xã</option>';
    const ws = wards[districtSelect.value] || [];
    ws.forEach(w=>{
        let opt = document.createElement('option');
        opt.value=w; opt.innerText=w;
        wardSelect.appendChild(opt);
    });
});

// Submit form
form.addEventListener('submit', e=>{
    e.preventDefault();
    const data = new FormData(form);

    fetch('update_profile.php', {
        method:'POST',
        body:data
    })
    .then(res => res.text())
    .then(text=>{
        try {
            const resp = JSON.parse(text.trim());
            if(resp.status==='success') showToast("Cập nhật thành công!", "success");
            else showToast("Cập nhật thất bại: "+(resp.error||resp.message), "error");
        } catch(e){
            console.error("Lỗi parse JSON:", e, text);
            showToast("Server trả dữ liệu không hợp lệ.", "error");
        }
    })
    .catch(err=>{
        console.error("Lỗi fetch:", err);
        showToast("Có lỗi xảy ra khi cập nhật thông tin.", "error");
    });
});









