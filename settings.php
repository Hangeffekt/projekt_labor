<div class="modal fade" id="settingsModal" tabindex="-1" aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered modal-xl"><div class="modal-content settings-modal">
  <div class="modal-header"><h5 class="modal-title">Beállítások</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Bezárás"></button></div>
  <div class="modal-body"><div class="settings-layout">
   <div class="settings-sidebar"><div class="nav nav-pills flex-column" id="settings-tabs" role="tablist">
    <button class="nav-link active" id="general-tab" data-bs-toggle="pill" data-bs-target="#general-settings" type="button" role="tab">Általános</button>
    <button class="nav-link" id="cat-tab" data-bs-toggle="pill" data-bs-target="#cat-settings" type="button" role="tab" data-advanced-tab hidden>Macska</button>
    <button class="nav-link" id="theme-tab" data-bs-toggle="pill" data-bs-target="#theme-settings" type="button" role="tab">Téma</button>
   </div></div>
   <div class="settings-content"><div class="tab-content">
    <div class="tab-pane fade show active" id="general-settings" role="tabpanel">
     <h5>Általános beállítások</h5>
     <label class="cat-toggle-row" for="advancedSettings"><span><strong>Bővített beállítások</strong><small>Extra megjelenési beállítások és a macska bekapcsolása</small></span><input type="checkbox" id="advancedSettings"></label>
    </div>
    <div class="tab-pane fade" id="cat-settings" role="tabpanel">
     <h5>A dög</h5>
     <label class="cat-toggle-row" for="catToggle"><span>A dög</span><input type="checkbox" id="catToggle" class="switch-input"></label>
     <div class="cat-choices" aria-label="Macska kiválasztása">
      <label><input type="radio" name="catChoice" value="assets/macsk.webp"><img src="assets/macsk.webp" alt="Fehér macska"></label>
      <label><input type="radio" name="catChoice" value="assets/macsk2.webp"><img src="assets/macsk2.webp" alt="Második macska"></label>
      <label><input type="radio" name="catChoice" value="assets/macsk3.webp"><img src="assets/macsk3.webp" alt="Harmadik macska"></label>
     </div>
     <form class="cat-upload-form" method="post" enctype="multipart/form-data" action="index.php">
      <input type="hidden" name="upload_cat_png" value="1"><label for="catPngUpload">Saját macska (PNG)</label>
      <input type="file" id="catPngUpload" name="cat_png" accept="image/png" required>
      <button type="submit" class="btn btn-primary btn-sm">PNG feltöltése</button>
      <small>A következő feltöltés felülírja az előző saját képet.</small>
     </form>
     <label class="cat-custom-choice" id="customCatChoice" hidden><input type="radio" name="catChoice" value="assets/custom-cat.png"><img src="assets/custom-cat.png" alt="Saját macska"><span>Saját kép</span></label>
    </div>
    <div class="tab-pane fade" id="theme-settings" role="tabpanel">
     <h5>Válassz témát</h5><p class="text-muted">A kiválasztott téma az egész oldalon érvényesül.</p>
     <div class="theme-options">
      <button type="button" class="theme-option" data-theme-choice="green"><span class="theme-color green"></span><span>Zöld</span></button>
      <button type="button" class="theme-option" data-theme-choice="blue"><span class="theme-color blue"></span><span>Kék</span></button>
      <button type="button" class="theme-option" data-theme-choice="purple"><span class="theme-color purple"></span><span>Lila</span></button>
      <button type="button" class="theme-option" data-theme-choice="red"><span class="theme-color red"></span><span>Piros</span></button>
      <button type="button" class="theme-option" data-theme-choice="orange"><span class="theme-color orange"></span><span>Narancs</span></button>
     </div>
     <div class="custom-theme-tools" data-advanced-content hidden><h6>Saját színpaletta</h6><div class="custom-color-row"><input type="text" id="customHex" placeholder="#2f8fdd" maxlength="7" aria-label="Hex színkód"><button type="button" id="addCustomTheme" class="btn btn-primary btn-sm">Paletta létrehozása</button></div><div id="customThemeList" class="theme-options custom-theme-list"></div></div>
    </div>
   </div></div>
  </div></div>
 </div></div>
</div>
