// ฟังก์ชันนี้จะทำงานเมื่อหน้าเว็บโหลดเสร็จสมบูรณ์
document.addEventListener('DOMContentLoaded', () => {
    // console.log("script.js: DOMContentLoaded fired!"); // ดีบัก

    // --- ส่วนที่ทำงานเฉพาะในหน้า "สินค้า" (products.php) ---
    const productsGrid = document.getElementById('productsGrid');
    if (productsGrid) {
        const searchInput = document.getElementById('searchProduct');
        const meatTypeSelect = document.getElementById('meatType');

        // สร้างฟังก์ชัน filterProducts ให้เรียกใช้ได้จาก HTML
        window.filterProducts = () => {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedType = meatTypeSelect.value.toLowerCase();
            const products = productsGrid.querySelectorAll('.product-card');

            products.forEach(product => {
                const productName = product.dataset.name.toLowerCase();
                const productType = product.dataset.type.toLowerCase();

                const matchesSearch = productName.includes(searchTerm);
                const matchesType = (selectedType === 'all') || (productType === selectedType);

                if (matchesSearch && matchesType) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        };
    }

    // --- ส่วนที่ทำงานเฉพาะในหน้า "สั่งซื้อ" (order.php) ---
    const paymentMethodSelect = document.getElementById('paymentMethod');
    if (paymentMethodSelect) {
        const bankTransferDetails = document.getElementById('bankTransferDetails');

        // ฟังก์ชันสำหรับซ่อน/แสดงรายละเอียดการโอนเงิน
        const toggleBankDetails = () => {
            if (paymentMethodSelect.value === 'bank_transfer' && bankTransferDetails) {
                bankTransferDetails.style.display = 'block';
            } else if (bankTransferDetails) {
                bankTransferDetails.style.display = 'none';
            }
        };

        // เรียกใช้ฟังก์ชันเมื่อมีการเปลี่ยนแปลง
        paymentMethodSelect.addEventListener('change', toggleBankDetails);
        
        // เรียกใช้ตอนโหลดหน้าเว็บครั้งแรก เผื่อมีการเลือกค่าไว้แล้ว
        toggleBankDetails();
    }
    
    // โค้ดที่ซ้ำซ้อน document.addEventListener('DOMContentLoaded', () => { ... }); ถูกลบออกแล้ว

     // --- Add to Cart / Update / Remove with AJAX ---
    document.body.addEventListener('submit', function(event) {
        // ตรวจสอบว่าเป็นฟอร์มที่ส่งไปยัง cart_actions.php หรือไม่
        if (event.target.action.includes('cart_actions.php')) {
            event.preventDefault(); // ป้องกันไม่ให้ฟอร์มทำงานแบบปกติ

            const form = event.target;
            const formData = new FormData(form);
            const actionUrl = form.action; // cart_actions.php

            fetch(actionUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // อัปเดตตัวเลขบนไอคอนตะกร้า (Header)
                    const cartBadges = document.querySelectorAll('.cart-count-badge');
                    if (cartBadges.length > 0) {
                        cartBadges.forEach(badge => {
                            badge.textContent = data.cart_item_count;
                        });
                    }
                    
                    // แสดงข้อความแจ้งเตือน
                    showToast(data.message);

                    // --- ส่วนจัดการ UI ของหน้าตะกร้า (order.php) แบบเรียลไทม์ ---
                    // ตรวจสอบว่ากำลังอยู่ในหน้า order.php หรือไม่
                    if (window.location.pathname.includes('order.php')) {
                        const productId = formData.get('product_id');
                        const actionType = formData.get('cart_action'); // ใช้ cart_action แทน action
                        const quantityInput = form.querySelector('.quantity-input-cart'); // สำหรับฟอร์มอัปเดต

                        if (actionType === 'update') {
                            const newQuantity = parseInt(quantityInput.value);
                            if (newQuantity === 0) {
                                // ถ้าอัปเดตเป็น 0 ให้ลบรายการนั้นออกจาก DOM
                                form.closest('.cart-item-editable').remove();
                            } else {
                                // อัปเดตราคารวมย่อย (ถ้ามี) - ต้องดึงราคาต่อหน่วยจาก DOM หรือส่งกลับจาก PHP
                                // ณ จุดนี้ เราจะอัปเดตแค่ราคารวมทั้งหมด
                            }
                        } else if (actionType === 'remove') {
                            // ลบรายการสินค้าออกจาก DOM
                            form.closest('.cart-item-editable').remove();
                        }

                        // อัปเดตราคารวมทั้งหมดของตะกร้า
                        const cartTotalSpan = document.querySelector('.cart-total span');
                        if (cartTotalSpan) {
                            cartTotalSpan.textContent = `฿${data.total_price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
                        }

                        // ถ้าตะกร้าว่างเปล่าหลังจากลบ/อัปเดต ให้แจ้งเตือนและอาจเปลี่ยนเส้นทาง
                        if (data.cart_item_count === 0) {
                            showToast('ตะกร้าสินค้าว่างเปล่า', 'info');
                            // อาจจะ redirect ไปหน้าสินค้าหลังจาก 2 วินาที
                            setTimeout(() => {
                                window.location.href = 'products.php';
                            }, 2000);
                        }
                    }

                } else {
                    showToast(data.message || 'เกิดข้อผิดพลาด', 'error');
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                showToast('เกิดข้อผิดพลาดในการเชื่อมต่อ', 'error');
            });
        }
    });

    // --- User Dropdown (คลิกเพื่อเปิด/ปิด) ---
    const userDropdownToggle = document.querySelector('.user-dropdown-toggle');
    const userDropdownMenu = document.querySelector('.user-dropdown-menu');
    const userDropdownChevron = userDropdownToggle ? userDropdownToggle.querySelector('.fa-chevron-down') : null;

    // console.log("script.js: userDropdownToggle element:", userDropdownToggle); // ดีบัก
    // console.log("script.js: userDropdownMenu element:", userDropdownMenu);     // ดีบัก

    if (userDropdownToggle && userDropdownMenu) {
        userDropdownToggle.addEventListener('click', (event) => {
            event.stopPropagation(); // ป้องกัน event จากการ propagate ไปยัง document ทันที

            // console.log("script.js: Dropdown toggle clicked!"); // ดีบัก
            // สลับคลาส 'show' บนเมนูดรอปดาวน์
            userDropdownMenu.classList.toggle('show');

            // สลับการหมุนของไอคอนลูกศร
            if (userDropdownChevron) {
                userDropdownChevron.style.transform = userDropdownMenu.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0deg)';
            }
        });

        // ปิดเมนูดรอปดาวน์เมื่อคลิกนอกพื้นที่เมนูหรือปุ่ม
        document.addEventListener('click', (event) => {
            // ตรวจสอบว่าการคลิกไม่ได้อยู่ภายในเมนู หรือไม่ได้อยู่บนปุ่ม toggle
            if (!userDropdownMenu.contains(event.target) && !userDropdownToggle.contains(event.target)) {
                if (userDropdownMenu.classList.contains('show')) {
                    userDropdownMenu.classList.remove('show');
                    if (userDropdownChevron) {
                        userDropdownChevron.style.transform = 'rotate(0deg)';
                    }
                }
            }
        });
    }

}); // สิ้นสุด DOMContentLoaded หลัก

// ฟังก์ชันสำหรับแสดง Toast Notification (ไม่ต้องแก้ไข)
function showToast(message, type = 'success') {
    // สร้าง container ถ้ายังไม่มี
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        document.body.appendChild(toastContainer);
    }

    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    toast.textContent = message;

    toastContainer.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('show');
    }, 100);

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 500);
    }, 3000);
}