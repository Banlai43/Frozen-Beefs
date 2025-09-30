// ฟังก์ชันนี้จะทำงานเมื่อหน้าเว็บโหลดเสร็จสมบูรณ์
document.addEventListener('DOMContentLoaded', () => {

    // products.php
    const productsGrid = document.getElementById('productsGrid');
    if (productsGrid) {
        const searchInput = document.getElementById('searchProduct');
        const meatTypeSelect = document.getElementById('meatType');

        //ฟังก์ชัน filterProducts ให้เรียกใช้ได้จาก HTML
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

    // order.php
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
    
     //Add to Cart / Update / Remove
    document.body.addEventListener('submit', function(event) {
        // ตรวจสอบฟอร์มที่ส่งไปยัง cart_actions
        if (event.target.action.includes('cart_actions.php')) {
            event.preventDefault();                         // ป้องกันไม่ให้ฟอร์มทำงานแบบปกติ

            const form = event.target;
            const formData = new FormData(form);
            const actionUrl = form.action; 

            fetch(actionUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // อัปเดตตัวเลขบนไอคอนตะกร้า
                    const cartBadges = document.querySelectorAll('.cart-count-badge');
                    if (cartBadges.length > 0) {
                        cartBadges.forEach(badge => {
                            badge.textContent = data.cart_item_count;
                        });
                    }                   
                    // แสดงข้อความแจ้งเตือน
                    showToast(data.message);

                    // จัดการ UI ของหน้าตะกร้าorder.php แบบเรียลไทม์ 
                    // ตรวจสอบว่ากำลังอยู่ในหน้า order
                    if (window.location.pathname.includes('order.php')) {
                        const productId = formData.get('product_id');
                        const actionType = formData.get('cart_action'); 
                        const quantityInput = form.querySelector('.quantity-input-cart'); // สำหรับฟอร์มอัปเดต

                        if (actionType === 'update') {
                            const newQuantity = parseInt(quantityInput.value);
                            if (newQuantity === 0) {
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

    //User Dropdown (คลิกเพื่อเปิด/ปิด)
    const userDropdownToggle = document.querySelector('.user-dropdown-toggle');
    const userDropdownMenu = document.querySelector('.user-dropdown-menu');
    const userDropdownChevron = userDropdownToggle ? userDropdownToggle.querySelector('.fa-chevron-down') : null;

    if (userDropdownToggle && userDropdownMenu) {
        userDropdownToggle.addEventListener('click', (event) => {
            event.stopPropagation(); 

            // สลับคลาส 'show' บนเมนูดรอปดาวน์
            userDropdownMenu.classList.toggle('show');

            // สลับการหมุนของไอคอนลูกศร
            if (userDropdownChevron) {
                userDropdownChevron.style.transform = userDropdownMenu.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0deg)';
            }
        });

        // ปิดเมนูดรอปดาวน์เมื่อคลิกนอกพื้นที่เมนูหรือปุ่ม
        document.addEventListener('click', (event) => {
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
// ปุ่มเรียงราคา
let currentSortMode = 0;
let isAnimating = false;

const sortModes = [
    {
        key: 'default',
        icon: 'fas fa-sort',
        textTH: 'ปกติ',
        textEN: 'Default',
        class: 'sort-default'
    },
    {
        key: 'price-low',
        icon: 'fas fa-sort-amount-up-alt',
        textTH: 'ต่ำ → สูง',
        textEN: 'Low → High',
        class: 'sort-low-high'
    },
    {
        key: 'price-high',
        icon: 'fas fa-sort-amount-down-alt', 
        textTH: 'สูง → ต่ำ',
        textEN: 'High → Low',
        class: 'sort-high-low'
    }
];

function cycleSortMode() {
    if (isAnimating) return; // ป้องกันการกดซ้ำระหว่าง animation
    
    isAnimating = true;
    currentSortMode = (currentSortMode + 1) % sortModes.length;
    
    const currentMode = sortModes[currentSortMode];
    const button = document.getElementById('sortButton');
    const icon = document.getElementById('sortIcon');
    const indicator = document.getElementById('sortIndicator');
    
    // เพิ่ม sorting class
    button.classList.add('sorting');
    
    // ตรวจสอบภาษา
    const isEnglish = document.documentElement.lang === 'en' || 
                     window.location.search.includes('lang=en') ||
                     document.body.classList.contains('lang-en');
    
    // เอฟเฟกต์การเปลี่ยน UI แบบ smooth
    setTimeout(() => {
        updateButtonUI(button, icon, indicator, currentMode, isEnglish);
        
        // เริ่มเรียงสินค้า
        sortProductsByMode(currentMode.key);
        
        // เล่นเสียงเอฟเฟกต์ (ถ้าต้องการ)
        playClickSound();
        
        // ลบ sorting class หลังจาก animation เสร็จ
        setTimeout(() => {
            button.classList.remove('sorting');
            isAnimating = false;
        }, 1000);
    }, 100);
    
    // สร้าง particle effect
    createParticleEffect(button);
}

function updateButtonUI(button, icon, indicator, mode, isEnglish) {
    // เอฟเฟกต์ fade out
    button.style.opacity = '0.7';
    button.style.transform = 'scale(0.95) rotateY(10deg)';
    
    setTimeout(() => {
        // อัปเดต class และเนื้อหา
        button.className = 'single-sort-btn ' + mode.class;
        icon.className = mode.icon;
        indicator.querySelector('.indicator-text').textContent = isEnglish ? mode.textEN : mode.textTH;
        
        // เอฟเฟกต์ fade in
        button.style.opacity = '1';
        button.style.transform = 'scale(1) rotateY(0deg)';
        
        // เพิ่ม vibration effect บนมือถือ (ถ้ารองรับ)
        if (navigator.vibrate) {
            navigator.vibrate(50);
        }
    }, 200);
}

function sortProductsByMode(sortType) {
    const grid = document.getElementById('productsGrid');
    const cards = Array.from(grid.querySelectorAll('.product-card'));
    
    // แสดง loading indicator
    showSortingProgress();
    
    // เพิ่ม class สำหรับ animation
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('sorting');
        }, index * 20);
    });

    setTimeout(() => {
        let sortedCards;
        
        switch(sortType) {
            case 'price-low':
                sortedCards = cards.sort((a, b) => {
                    return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                });
                break;
            case 'price-high':
                sortedCards = cards.sort((a, b) => {
                    return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                });
                break;
            case 'default':
            default:
                sortedCards = cards.sort((a, b) => {
                    return parseInt(a.dataset.id) - parseInt(b.dataset.id);
                });
                break;
        }

        grid.innerHTML = '';
        
        sortedCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.remove('sorting');
                card.classList.add('sorted');
                grid.appendChild(card);
                card.style.animationDelay = `${index * 0.05}s`;
            }, index * 40);
        });

        // ลบ class animation หลังจากเสร็จ
        setTimeout(() => {
            sortedCards.forEach(card => {
                card.classList.remove('sorted');
                card.style.animationDelay = '';
            });
            hideSortingProgress();
        }, sortedCards.length * 40 + 600);

    }, 300);
}

// สร้าง particle effect
function createParticleEffect(button) {
    const rect = button.getBoundingClientRect();
    const colors = ['#FFD700', '#FFA500', '#FF6347', '#32CD32', '#1E90FF'];
    
    for (let i = 0; i < 8; i++) {
        const particle = document.createElement('div');
        particle.style.position = 'fixed';
        particle.style.left = rect.left + rect.width/2 + 'px';
        particle.style.top = rect.top + rect.height/2 + 'px';
        particle.style.width = '6px';
        particle.style.height = '6px';
        particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        particle.style.borderRadius = '50%';
        particle.style.pointerEvents = 'none';
        particle.style.zIndex = '9999';
        particle.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        
        document.body.appendChild(particle);
        
        setTimeout(() => {
            const angle = (Math.PI * 2 * i) / 8;
            const distance = 100 + Math.random() * 50;
            
            particle.style.transform = `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px) scale(0)`;
            particle.style.opacity = '0';
        }, 50);
        
        setTimeout(() => {
            document.body.removeChild(particle);
        }, 900);
    }
}

// แสดง progress indicator
function showSortingProgress() {
    let progress = document.getElementById('sortProgress');
    if (!progress) {
        progress = document.createElement('div');
        progress.id = 'sortProgress';
        progress.innerHTML = `
            <div style="
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(0,0,0,0.8);
                color: white;
                padding: 20px 30px;
                border-radius: 10px;
                z-index: 10000;
                display: flex;
                align-items: center;
                gap: 15px;
                backdrop-filter: blur(5px);
            ">
                <div style="
                    width: 20px;
                    height: 20px;
                    border: 2px solid #ffffff;
                    border-top: 2px solid transparent;
                    border-radius: 50%;
                    animation: spin 1s linear infinite;
                "></div>
                <span>กำลังเรียงลำดับ...</span>
            </div>
        `;
        document.body.appendChild(progress);
    }
    progress.style.display = 'block';
}

function hideSortingProgress() {
    const progress = document.getElementById('sortProgress');
    if (progress) {
        progress.style.display = 'none';
    }
}

// เล่นเสียงเอฟเฟกต์ 
function playClickSound() {
    // สร้างเสียง beep สั้น ๆ ด้วย Web Audio API
    if (typeof AudioContext !== 'undefined' || typeof webkitAudioContext !== 'undefined') {
        const audioContext = new (AudioContext || webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.value = 800;
        oscillator.type = 'sine';
        
        gainNode.gain.setValueAtTime(0, audioContext.currentTime);
        gainNode.gain.linearRampToValueAtTime(0.1, audioContext.currentTime + 0.01);
        gainNode.gain.linearRampToValueAtTime(0, audioContext.currentTime + 0.1);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.1);
    }
}

// เพิ่ม CSS สำหรับ spin animation
document.addEventListener('DOMContentLoaded', () => {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    `;
    document.head.appendChild(style);

    // ฟังก์ชันค้นหาเดิม
    const productsGrid = document.getElementById('productsGrid');
    if (productsGrid) {
        const searchInput = document.getElementById('searchProduct');

        window.filterProducts = () => {
            const searchTerm = searchInput.value.toLowerCase();
            const products = productsGrid.querySelectorAll('.product-card');

            products.forEach(product => {
                const productName = product.dataset.name.toLowerCase();
                const matchesSearch = productName.includes(searchTerm);

                if (matchesSearch) {
                    product.style.display = 'block';
                    product.style.animation = 'fadeIn 0.3s ease';
                } else {
                    product.style.display = 'none';
                }
            });
        };
    }
});