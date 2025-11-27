document.addEventListener("DOMContentLoaded", () => {
    const productTableBody = document.getElementById("productTableBody");
    const addProductForm = document.getElementById("addProductForm");

    function loadProducts() {
        fetch('get_products.php')
            .then(res => res.json())
            .then(products => {
                productTableBody.innerHTML = "";
                products.forEach(p => {
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td>${p.id}</td>
                        <td><input type="text" value="${p.name}" data-id="${p.id}" data-field="name" class="edit-input" /></td>
                        <td><input type="number" value="${p.price}" data-id="${p.id}" data-field="price" class="edit-input" /></td>
                        <td><input type="text" value="${p.size}" data-id="${p.id}" data-field="size" class="edit-input" /></td>
                        <td><input type="text" value="${p.description}" data-id="${p.id}" data-field="description" class="edit-input" /></td>
                        <td><input type="text" value="${p.image}" data-id="${p.id}" data-field="image" class="edit-input" /></td>
                        <td>
                            <button class="btn-update" data-id="${p.id}">Cập nhật</button>
                            <button class="btn-delete" data-id="${p.id}">Xóa</button>
                        </td>
                    `;
                    productTableBody.appendChild(tr);
                });

                // Gán sự kiện cho nút cập nhật
                document.querySelectorAll(".btn-update").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const id = this.dataset.id;
                        const row = this.closest("tr");
                        const inputs = row.querySelectorAll(".edit-input");

                        const data = { id: id };
                        inputs.forEach(input => {
                            if (input.dataset.id === id) {
                                data[input.dataset.field] = input.value;
                            }
                        });

                        fetch('update_product.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(data)
                        }).then(res => res.json())
                        .then(resp => {
                            if (resp.status === "success") {
                                alert("Cập nhật thành công");
                                loadProducts();
                            } else {
                                alert("Cập nhật thất bại");
                            }
                        });
                    });
                });

                // Gán sự kiện cho nút xóa
                document.querySelectorAll(".btn-delete").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const id = this.dataset.id;
                        if (confirm("Bạn có chắc muốn xóa sản phẩm này?")) {
                            fetch('delete_product.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ id })
                            }).then(res => res.json())
                            .then(resp => {
                                if (resp.status === "success") {
                                    alert("Xóa thành công");
                                    loadProducts();
                                } else {
                                    alert("Xóa thất bại");
                                }
                            });
                        }
                    });
                });
            })
            .catch(err => {
                console.error("Lỗi load sản phẩm:", err);
            });
    }

    addProductForm.addEventListener("submit", function(e) {
        e.preventDefault();
        const formData = new FormData(addProductForm);

        fetch('add_product.php', {
            method: 'POST',
            body: formData
        }).then(res => res.json())
        .then(resp => {
            if (resp.status === "success") {
                alert("Thêm sản phẩm thành công");
                addProductForm.reset();
                loadProducts();
            } else {
                alert("Thêm sản phẩm thất bại");
            }
        }).catch(err => {
            console.error("Lỗi thêm sản phẩm:", err);
        });
    });

    loadProducts();
});
