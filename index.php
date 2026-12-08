
<?php
ob_start();
session_start();
require_once "private/shop_connect.php";

// A single replaceable PNG decoration; only validated PNG uploads are accepted.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_cat_png'])) {
    if (!empty($_FILES['cat_png']['tmp_name']) && is_uploaded_file($_FILES['cat_png']['tmp_name'])) {
        $imageInfo = @getimagesize($_FILES['cat_png']['tmp_name']);
        if ($imageInfo && $imageInfo['mime'] === 'image/png' && (int)$_FILES['cat_png']['size'] <= 5 * 1024 * 1024) {
            move_uploaded_file($_FILES['cat_png']['tmp_name'], __DIR__ . '/assets/custom-cat.png');
        }
    }
    header('Location: index.php?cat_uploaded=1');
    exit;
}

// Lightweight JSON endpoint used by the live search dropdown.
if (isset($_GET['ajax_search'])) {
    header('Content-Type: application/json; charset=utf-8');
    $matches = array_slice(search_products((string)($_GET['q'] ?? '')), 0, 3);
    $suggestions = array_map(static function ($product) {
        return ['name' => $product['product_name'], 'url' => 'index.php?page=product&id=' . (int)$product['id']];
    }, $matches);
    echo json_encode($suggestions, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$errors = [];
$success = [];
$page = isset($_GET['page']) ? $_GET['page'] : 'main';

$page = preg_replace('/[^a-zA-Z0-9-_]/', '', $page);

$file = load_page_file($page);

if ($_SERVER['REQUEST_METHOD'] === 'POST' and isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = 1;

    $data = $_SESSION["cart_data"] ?? [];
    $carts = $data["cart"] ?? [];

    $found = false;
    foreach ($carts as &$cart) {
        if ($cart["id"] == $product_id) {
            $cart["quantity"] += $quantity;
            $found = true;
            break;
        }
    }
    unset($cart);

    if (!$found) {
        $product_data = product_details($product_id);
        if (!empty($product_data["product"])) {
            $product = $product_data["product"];
            $carts[] = [
                "id" => $product["id"],
                "price" => $product["sale_price"],
                "quantity" => $quantity
            ];
        } else {
            header("Location: index.php?page=main&error=7");
            exit;
        }
    }

    $_SESSION["cart_data"]["cart"] = $carts;

    header("Location: " . $_SERVER['REQUEST_URI'] . "&success=4");
    exit;
}
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webshop neve</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <div class="header-head"></div>

    <?php require_once("menu.php"); ?>

    <main class="container page-container">

        <?php
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<h2>404 - Az oldal nem található</h2>";
        }
        ?>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-warning" role="alert">
                    <?= $error ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (isset($_GET["success"]) && in_array($_GET["success"], [1, 2, 3])): ?>
            <div class="alert alert-success" role="alert">
                <?php if ($_GET["success"] == 1): ?>
                    Sikeres törlés!
                <?php elseif ($_GET["success"] == 2): ?>
                    Sikeres frissítés!
                <?php elseif ($_GET["success"] == 3): ?>
                    Sikeres létrehozás!
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </main>

    <footer class="site-footer">
        <?php require_once("footer.php"); ?>
    </footer>

    <img id="floatingCat" class="floating-cat" src="assets/macsk.webp" alt="Dekorációs macska" aria-hidden="true">

    <button id="scrollToTop" type="button" aria-label="Vissza az oldal tetejére">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const themeButtons = document.querySelectorAll('[data-theme-choice]');
            const advancedToggle = document.getElementById('advancedSettings');
            const advancedTab = document.querySelector('[data-advanced-tab]');
            const customThemeArea = document.querySelector('[data-advanced-content]');
            const catTab = document.getElementById('cat-tab');
            const catToggle = document.getElementById('catToggle');
            const floatingCat = document.getElementById('floatingCat');
            const catChoices = document.querySelectorAll('input[name="catChoice"]');

            function applyTheme(theme) {
                const custom = JSON.parse(localStorage.getItem('shopCustomThemes') || '[]');
                const selectedCustom = custom.find(item => item.id === theme);
                if (selectedCustom) {
                    const c = selectedCustom.hex;
                    document.documentElement.removeAttribute('data-theme');
                    document.documentElement.style.setProperty('--brand-primary', c);
                    document.documentElement.style.setProperty('--brand-hover', shadeColor(c, -12));
                    document.documentElement.style.setProperty('--brand-dark', shadeColor(c, -8));
                    document.documentElement.style.setProperty('--brand-deep', shadeColor(c, -18));
                    document.documentElement.style.setProperty('--brand-deeper', shadeColor(c, -25));
                    document.documentElement.style.setProperty('--brand-soft', shadeColor(c, 90));
                } else {
                    document.documentElement.style.cssText = document.documentElement.style.cssText
                        .replace(/--brand-(primary|hover|dark|deep|deeper|soft):[^;]+;?/g, '');
                    if (theme === 'green') document.documentElement.removeAttribute('data-theme');
                    else document.documentElement.dataset.theme = theme;
                }
                localStorage.setItem('shopTheme', theme);
                themeButtons.forEach(button => button.classList.toggle('active', button.dataset.themeChoice === theme));
                renderCustomThemes();
            }
            function shadeColor(hex, percent) {
                const n = parseInt(hex.slice(1), 16);
                const target = percent < 0 ? 0 : 255, p = Math.abs(percent) / 100;
                const r = Math.round((target - (n >> 16) + (n >> 16)) * (1-p) + target*p);
                const g0 = (n >> 8) & 255, b0 = n & 255, r0 = (n >> 16) & 255;
                const mix = v => Math.round(v + (target-v)*p);
                return '#' + [mix(r0),mix(g0),mix(b0)].map(v=>v.toString(16).padStart(2,'0')).join('');
            }
            const customThemeList = document.getElementById('customThemeList');
            function renderCustomThemes() {
                if (!customThemeList) return;
                const custom = JSON.parse(localStorage.getItem('shopCustomThemes') || '[]');
                customThemeList.innerHTML = '';
                custom.forEach(item => {
                    const wrap = document.createElement('div'); wrap.className = 'custom-theme-item';
                    const choose = document.createElement('button'); choose.type='button'; choose.className='theme-option';
                    choose.innerHTML = '<span class="theme-color" style="background:'+item.hex+'"></span><span></span>';
                    choose.querySelector('span:last-child').textContent = item.name;
                    choose.addEventListener('click', () => applyTheme(item.id));
                    const remove = document.createElement('button'); remove.type='button'; remove.className='custom-theme-delete'; remove.textContent='Törlés';
                    remove.addEventListener('click', () => { const next=custom.filter(x=>x.id!==item.id); localStorage.setItem('shopCustomThemes',JSON.stringify(next)); if(localStorage.getItem('shopTheme')===item.id) applyTheme('green'); else renderCustomThemes(); });
                    wrap.append(choose,remove); customThemeList.append(wrap);
                });
            }
            const savedTheme = localStorage.getItem('shopTheme') || 'green';
            applyTheme(savedTheme);
            const advanced = localStorage.getItem('advancedShopSettings') === 'true';
            if (advancedToggle) advancedToggle.checked = advanced;
            function setAdvanced(enabled) {
                localStorage.setItem('advancedShopSettings', String(enabled));
                if (advancedTab) advancedTab.hidden = !enabled;
                if (customThemeArea) customThemeArea.hidden = !enabled;
                if (!enabled && catTab && catTab.classList.contains('active')) bootstrap.Tab.getOrCreateInstance(document.getElementById('general-tab')).show();
            }
            setAdvanced(advanced);
            if (advancedToggle) advancedToggle.addEventListener('change', () => setAdvanced(advancedToggle.checked));

            const catEnabled = localStorage.getItem('showShopCat') === 'true';
            const uploadedCat = new URLSearchParams(window.location.search).get('cat_uploaded') === '1' && <?php echo file_exists(__DIR__ . '/assets/custom-cat.png') ? 'true' : 'false'; ?>;
            const savedCat = uploadedCat ? 'assets/custom-cat.png' : (localStorage.getItem('shopCatImage') || 'assets/macsk.webp');
            if (uploadedCat) localStorage.setItem('shopCatImage', savedCat);
            if (catToggle) catToggle.checked = catEnabled;
            if (floatingCat) { floatingCat.src = savedCat; floatingCat.classList.toggle('is-visible', catEnabled); }
            catChoices.forEach(choice => { choice.checked = choice.value === savedCat; choice.addEventListener('change', () => { if(choice.checked){localStorage.setItem('shopCatImage',choice.value); floatingCat.src=choice.value;} }); });
            const customCatChoice = document.getElementById('customCatChoice');
            if (customCatChoice && <?php echo file_exists(__DIR__ . '/assets/custom-cat.png') ? 'true' : 'false'; ?>) { customCatChoice.hidden = false; const customRadio=customCatChoice.querySelector('input'); if(customRadio) { customRadio.checked=savedCat==='assets/custom-cat.png'; customRadio.addEventListener('change',()=>{if(customRadio.checked){localStorage.setItem('shopCatImage',customRadio.value);floatingCat.src=customRadio.value;}}); } }
            if (catToggle && floatingCat) catToggle.addEventListener('change', function () { localStorage.setItem('showShopCat', String(this.checked)); floatingCat.classList.toggle('is-visible', this.checked); });

            const hexInput = document.getElementById('customHex');
            const addCustomTheme = document.getElementById('addCustomTheme');
            if (addCustomTheme) addCustomTheme.addEventListener('click', () => {
                let hex = hexInput.value.trim(); if (!/^#[0-9a-fA-F]{6}$/.test(hex)) { hexInput.setCustomValidity('Adj meg egy érvényes #RRGGBB hex kódot.'); hexInput.reportValidity(); return; }
                hexInput.setCustomValidity(''); hex=hex.toLowerCase();
                const custom=JSON.parse(localStorage.getItem('shopCustomThemes')||'[]');
                const id='custom-'+Date.now(); custom.push({id,hex,name:hex.toUpperCase()}); localStorage.setItem('shopCustomThemes',JSON.stringify(custom)); applyTheme(id); hexInput.value='';
            });

            // Browser-download-style cart ghost starts just below the header cart
            // and travels a short distance upward into the original cart icon.
            if (new URLSearchParams(window.location.search).get('success') === '4') {
                const target = document.querySelector('#headerCartButton .cart-icon');
                if (target) {
                    const rect = target.getBoundingClientRect();
                    const ghost = document.createElement('span');

                    ghost.className = 'cart-flying-ghost';
                    ghost.innerHTML = '<i class="bi bi-cart-fill"></i>';

                    const ghostSize = 27;
                    const startTop = rect.bottom + 6;
                    const destinationTop = rect.top + (rect.height - ghostSize) / 2;

                    ghost.style.left = (rect.left + rect.width / 2 - ghostSize / 2) + 'px';
                    ghost.style.top = startTop + 'px';
                    document.body.appendChild(ghost);

                    requestAnimationFrame(() => {
                        const travelY = destinationTop - startTop;
                        ghost.style.transform = `translateY(${travelY}px) scale(.35)`;
                        ghost.style.opacity = '0';
                    });

                    setTimeout(() => ghost.remove(), 800);
                }
            }

            // Live top-three product suggestions.
            const searchInput=document.querySelector('.search-input');
            const searchForm=document.querySelector('.search-form');
            if(searchInput && searchForm){
                const dropdown=document.createElement('div'); dropdown.className='search-suggestions'; searchForm.appendChild(dropdown);
                let timer=null, controller=null;
                searchInput.setAttribute('autocomplete','off');
                searchInput.addEventListener('input',()=>{
                    clearTimeout(timer); const q=searchInput.value.trim(); dropdown.innerHTML=''; dropdown.classList.remove('is-open');
                    if(q.length<2)return;
                    timer=setTimeout(async()=>{
                        if(controller)controller.abort(); controller=new AbortController();
                        try{const response=await fetch('index.php?ajax_search=1&q='+encodeURIComponent(q),{signal:controller.signal}); const rows=await response.json();
                            dropdown.innerHTML=''; rows.forEach(row=>{const a=document.createElement('a');a.href=row.url;a.textContent=row.name;dropdown.appendChild(a);});
                            if(rows.length){const all=document.createElement('a');all.className='search-all-results';all.href='index.php?page=search&q='+encodeURIComponent(q);all.textContent='Összes találat megtekintése';dropdown.appendChild(all);dropdown.classList.add('is-open');}
                        }catch(error){if(error.name!=='AbortError')console.error(error);}
                    },180);
                });
                document.addEventListener('click',e=>{if(!searchForm.contains(e.target))dropdown.classList.remove('is-open');});
                searchInput.addEventListener('focus',()=>{if(dropdown.children.length)dropdown.classList.add('is-open');});
            }

            themeButtons.forEach(button => button.addEventListener('click', function () { applyTheme(this.dataset.themeChoice); }));

            const scrollButton = document.getElementById('scrollToTop');

            window.addEventListener('scroll', function () {
                scrollButton.classList.toggle('visible', window.scrollY > 300);
            });

            scrollButton.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

        });
    </script>

</body>
</html>

<?php ob_end_flush(); ?>
