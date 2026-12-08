<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Network Diagram & IT Asset Editor</title>
    <link rel="stylesheet" href="style_7.css">
    <!-- ใช้ FontAwesome สำหรับไอคอนอุปกรณ์ Network -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- แถบเมนูด้านบน -->
    <header class="topbar">
        <div class="logo">
            <img class="logo-image" src="รูปอุปกรณ์/โลโก้-removebg-preview.png" alt="">
            NetAsset Diagram Editor
        </div>
        <div class="actions">
            <button id="sidebar-toggle" class="icon-button" type="button" onclick="toggleSidebar()" aria-label="ยุบหรือขยายแถบเครื่องมือ" title="ยุบ/ขยายแถบเครื่องมือ">
                <i class="fa-solid fa-bars"></i>
            </button>
            <button id="theme-toggle" class="icon-button" type="button" onclick="toggleTheme()" aria-label="สลับโหมดสว่างและมืด" title="สลับโหมดสว่าง/มืด">
                <i id="theme-toggle-icon" class="fa-solid fa-moon"></i>
            </button>
            <button id="blueprint-toggle" class="icon-button" type="button" onclick="toggleThemeMode('blueprint')" aria-label="โหมดพิมพ์เขียว" title="โหมดพิมพ์เขียว">
                <i class="fa-solid fa-drafting-compass"></i>
            </button>
            <button id="undo-button" class="icon-button" type="button" onclick="undoDiagram()" aria-label="ย้อนกลับ" title="ย้อนกลับ (Ctrl+Z)" disabled>
                <i class="fa-solid fa-rotate-left"></i>
            </button>
            <button id="redo-button" class="icon-button" type="button" onclick="redoDiagram()" aria-label="ทำซ้ำ" title="ทำซ้ำ (Ctrl+Y)" disabled>
                <i class="fa-solid fa-rotate-right"></i>
            </button>
            <button id="device-label-toggle" class="btn btn-secondary" type="button" onclick="toggleDeviceLabels()" aria-pressed="false" title="แสดงชื่ออุปกรณ์ทั้งหมด">
                <i class="fa-solid fa-tags" aria-hidden="true"></i> <span>แสดงชื่อ</span>
            </button>
            <button class="btn btn-secondary" type="button" onclick="exportAssetsCsv()" title="ส่งออกรายการอุปกรณ์และสายเป็น CSV">
                <i class="fa-solid fa-file-csv"></i> CSV
            </button>
            <button class="btn btn-primary" onclick="saveDiagram()">
                <i class="fa-solid fa-floppy-disk"></i> บันทึกแผนผัง
            </button>
            <button class="btn btn-secondary" type="button" onclick="exportDiagramPng()" title="ดาวน์โหลดแผนผังชั้นปัจจุบันเป็น PNG">
                <i class="fa-solid fa-image"></i> PNG
            </button>
            <button class="btn btn-secondary" type="button" onclick="printDiagram()" title="พิมพ์หรือบันทึกแผนผังชั้นปัจจุบันเป็น PDF">
                <i class="fa-solid fa-print"></i> พิมพ์ / PDF
            </button>
            <button class="btn btn-danger" onclick="clearCanvas()">
                <i class="fa-solid fa-trash"></i> ล้างหน้าจอ
            </button>
        </div>
    </header>

    <div class="main-container">
        <!-- แถบเครื่องมือด้านซ้าย (คลังอุปกรณ์) -->
        <aside class="sidebar">
            <h3 class="sidebar-title">
                อุปกรณ์ Network
                <i class="fa-regular fa-circle-question" title="คลิกที่อุปกรณ์เพื่อเพิ่มลงในแผนผัง" aria-label="วิธีใช้งาน"></i>
            </h3>
            <p class="hint sidebar-hint">คลิกเพื่อเพิ่มลงในผัง</p>
            <div class="drawing-tools">
                <h4>เครื่องมือวาดแปลน</h4>
                <button id="btn-room-mode" class="btn btn-secondary drawing-mode-button" onclick="toggleRoomMode()">
                    <i class="fa-solid fa-vector-square"></i> โหมดสร้างห้อง: <span id="room-status">ปิด</span>
                </button>
                <button id="btn-room-erase-mode" class="btn btn-secondary drawing-mode-button" onclick="toggleRoomEraseMode()">
                    <i class="fa-solid fa-eraser"></i> ยางลบเส้นผนัง: <span id="room-erase-status">ปิด</span>
                </button>
                <button id="free-wall-button" type="button" class="btn btn-secondary drawing-mode-button" onclick="toggleFreeWallMode()">
                    <i class="fa-solid fa-pencil-ruler"></i> วาดผนังอิสระ
                </button>
                <button id="dimension-button" type="button" class="btn btn-secondary drawing-mode-button" onclick="toggleDimensionMode()">
                    <i class="fa-solid fa-ruler-combined"></i> เส้นบอกขนาด
                </button>
                <button id="annotation-button" type="button" class="btn btn-secondary drawing-mode-button" onclick="toggleAnnotationMode()">
                    <i class="fa-solid fa-t"></i> กล่องข้อความ
                </button>
                <button id="door-button" type="button" class="btn btn-secondary drawing-mode-button" onclick="toggleDoorMode()" aria-pressed="false" title="คลิกบนผนังเพื่อวางประตู; เลือกประตูแล้วกด R เพื่อพลิกด้านเปิด หรือ Shift+R เพื่อสลับบานพับ">
                    <i class="fa-solid fa-bezier-curve"></i> วาดเส้นโค้งประตู
                </button>
                <div id="door-rotation-controls" class="door-rotation-controls" hidden>
                    <label for="door-rotation-input">หมุนเส้นโค้ง <span id="door-rotation-value">0°</span></label>
                    <label for="door-rotation-number">กรอกมุมที่ต้องการ</label>
                    <div class="door-angle-entry">
                        <input id="door-rotation-number" type="number" min="0" max="360" step="1" value="0" aria-label="กรอกมุมเส้นโค้ง 0 ถึง 360 องศา" onchange="setSelectedDoorRotation(this.value)">
                        <span>°</span>
                    </div>
                    <input id="door-rotation-input" type="range" min="0" max="360" step="1" value="0" oninput="setSelectedDoorRotation(this.value)">
                    <div class="door-flip-controls">
                        <button id="door-flip-hinge-button" type="button" class="door-flip-button" onclick="toggleSelectedDoorFlip('hinge')" aria-label="สลับด้านบานพับ" aria-pressed="false" title="สลับด้านบานพับ (Shift+R)">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 5h18M3 5l3-3M3 5l3 3M21 5l-3-3M21 5l-3 3M4 11v10h10L4 11zM20 11v10H10l10-10z"></path>
                            </svg>
                        </button>
                        <button id="door-flip-swing-button" type="button" class="door-flip-button" onclick="toggleSelectedDoorFlip('swing')" aria-label="สลับทิศทางวงสวิง" aria-pressed="false" title="สลับทิศทางวงสวิง (R)">
                            <svg class="door-flip-icon-vertical" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 5h18M3 5l3-3M3 5l3 3M21 5l-3-3M21 5l-3 3M4 11v10h10L4 11zM20 11v10H10l10-10z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <label class="toggle-row"><input id="snap-grid-toggle" type="checkbox" checked onchange="snapToGridEnabled=this.checked"> ดูดเข้า Grid</label>
            </div>
            <div class="floor-tools">
                <label for="floor-select">หน้ากระดาษ / ชั้น</label>
                <div class="floor-select-row">
                    <select id="floor-select" onchange="changeFloor(this.value)"></select>
                    <button id="edit-floor-button" type="button" class="btn btn-secondary floor-action-button" onclick="startFloorRename()" aria-label="แก้ไขชื่อชั้น" title="แก้ไขชื่อชั้น" disabled>
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button id="delete-floor-button" type="button" class="btn btn-danger floor-action-button" onclick="deleteCurrentFloor()" aria-label="ลบชั้น" title="ลบชั้น" disabled>
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
                <label id="floor-name-label" for="floor-name-input">ชื่อหน้ากระดาษใหม่</label>
                <div class="floor-select-row">
                    <input id="floor-name-input" type="text" maxlength="40" placeholder="เช่น ชั้น 2" onkeydown="if (event.key === 'Enter') { event.preventDefault(); submitFloorName(); }">
                    <button id="floor-name-cancel-button" type="button" class="btn btn-secondary floor-name-cancel-button" onclick="cancelFloorRename()" aria-label="ยกเลิกแก้ไขชื่อชั้น" title="ยกเลิก" hidden>
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <button id="floor-name-submit-button" type="button" class="btn btn-secondary floor-name-submit-button" onclick="submitFloorName()" aria-label="เพิ่มชั้น" title="เพิ่มชั้น">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
                <label for="grid-meters-input">มาตราส่วนกริด</label>
                <div class="floor-select-row">
                    <input id="grid-meters-input" type="number" min="0.1" step="0.1" value="1" onchange="updateGridScale(this.value)" title="เมตรต่อ 25px หนึ่งช่องกริด">
                    <span class="input-unit">ม./ช่องกริด</span>
                </div>
            </div>
            <div class="blueprint-tools">
                <h4>แบบแปลนอาคาร</h4>
                <label class="upload-underlay-button btn btn-secondary" for="underlay-upload">
                    <i class="fa-solid fa-image"></i> อัปโหลดแปลน
                </label>
                <input id="underlay-upload" type="file" accept="image/png,image/jpeg,image/webp" onchange="uploadFloorUnderlay(event)" hidden>
                <div class="underlay-controls">
                    <label for="underlay-opacity">ความโปร่งใส <span id="underlay-opacity-value">70%</span></label>
                    <input id="underlay-opacity" type="range" min="10" max="100" value="70" oninput="updateUnderlayOpacity(this.value)">
                    <label for="underlay-scale">สเกลรูป <span id="underlay-scale-value">100%</span></label>
                    <input id="underlay-scale" type="range" min="10" max="300" value="100" oninput="updateUnderlayScale(this.value)">
                </div>
                <div class="underlay-actions">
                    <button id="underlay-lock-button" type="button" class="btn btn-secondary" onclick="toggleUnderlayLock()"><i class="fa-solid fa-lock-open"></i> ล็อก</button>
                    <button type="button" class="btn btn-danger" onclick="removeFloorUnderlay()"><i class="fa-solid fa-trash"></i> ลบรูป</button>
                </div>
            </div>
            <div class="title-block-tools">
                <h4>กรอบ Title Block</h4>
                <label class="toggle-row"><input id="title-block-enabled" type="checkbox" onchange="updateTitleBlockField('enabled', this.checked)"> แสดงกรอบ Title Block</label>
                <input id="title-project-name" type="text" placeholder="ชื่อโครงการ" onchange="updateTitleBlockField('projectName', this.value)">
                <input id="title-drawn-by" type="text" placeholder="ผู้เขียนแบบ" onchange="updateTitleBlockField('drawnBy', this.value)">
                <div class="title-block-mini-row">
                    <input id="title-date" type="date" onchange="updateTitleBlockField('date', this.value)">
                    <input id="title-scale" type="text" placeholder="1:100" onchange="updateTitleBlockField('scale', this.value)">
                </div>
            </div>
            <div class="cable-tools">
                <h4>เลือกชนิดสาย</h4>
                <button type="button" class="device-item cable-type-button" data-cable-type="fiber" aria-pressed="false" onclick="selectCableType('fiber')">
                    <i class="fa-solid fa-wave-square" style="color: #8b5cf6;"></i> สาย Fiber
                </button>
                <button type="button" class="device-item cable-type-button" data-cable-type="rj45" aria-pressed="false" onclick="selectCableType('rj45')">
                    <i class="fa-solid fa-ethernet" style="color: #1f63f7;"></i> สาย RJ45
                </button>
                <label for="cable-routing-mode">ทิศทางเดินสาย</label>
                <select id="cable-routing-mode" onchange="selectCableRoutingMode(this.value)">
                    <option value="auto">อัตโนมัติ</option>
                    <option value="bottom">เดินสายลงล่าง (อ้อมใต้พื้น)</option>
                </select>
                <button id="branch-cable-button" type="button" class="device-item branch-cable-button" aria-pressed="false" onclick="toggleBranchCableMode()">
                    <i class="fa-solid fa-code-branch"></i> สายแตกแขนง: <span id="branch-cable-status">ปิด</span>
                </button>
                <p id="cable-selection-status" class="hint">เลือกชนิดสายแล้วลากจากอุปกรณ์ต้นทางไปยังปลายทาง; คลิกชนิดสายเดิมเพื่อยกเลิก</p>
                <p class="hint">เปิดสายแตกแขนง แล้วลากจากสวิตช์ไปหลายอุปกรณ์ หรือจากหลายอุปกรณ์เข้าหาสวิตช์ตัวเดียว</p>
                <div class="cable-legend" aria-label="คำอธิบายสีสาย">
                    <strong>UTP (RJ45)</strong>
                    <div class="cable-legend-item"><span class="cable-legend-swatch cable-color-client-switch"></span>น้ำเงิน: Computer / Client → Switch</div>
                    <div class="cable-legend-item"><span class="cable-legend-swatch cable-color-uplink"></span>เหลือง: Switch → Switch (Uplink)</div>
                    <div class="cable-legend-item"><span class="cable-legend-swatch cable-color-management"></span>แดง: Switch Management</div>
                    <div class="cable-legend-item"><span class="cable-legend-swatch cable-color-layer3"></span>ส้ม: Switch → Layer 3 Switch</div>
                    <strong>Fiber Optic</strong>
                    <div class="cable-legend-item"><span class="cable-legend-swatch cable-color-fiber"></span>ม่วง: Switch → Switch (Fiber Uplink)</div>
                </div>
            </div>
            <div class="device-list">
                <h4>โครงสร้างอาคาร</h4>
                <button class="device-item" onclick="addNode('Server Rack', 'fa-server', '#475569')">
                    <i class="fa-solid fa-server" style="color: #475569;"></i> ตู้ Rack
                </button>
                <button class="device-item" onclick="addNode('Window', 'fa-window-maximize', '#38bdf8')">
                    <i class="fa-solid fa-window-maximize" style="color: #38bdf8;"></i> หน้าต่าง
                </button>
                <button class="device-item" onclick="addNode('Pillar', 'fa-building-columns', '#94a3b8')">
                    <i class="fa-solid fa-building-columns" style="color: #94a3b8;"></i> เสาอาคาร
                </button>
                <button class="device-item" onclick="addNode('Outlet', 'fa-plug', '#6366f1')">
                    <img class="device-item-image" src="รูปอุปกรณ์/Outlet.png" alt=""> Outlet
                </button>
                <button class="device-item" onclick="addNode('Switch Hub', 'fa-network-wired', '#3498db')">
                    <img class="device-item-image" src="รูปอุปกรณ์/network-hup.png" alt=""> Switch Hub
                </button>
                <button class="device-item" onclick="addNode('Switch Manage', 'fa-sliders', '#0ea5e9')">
                    <img class="device-item-image" src="รูปอุปกรณ์/Switch manage.png" alt=""> Switch Manage
                </button>
                <button class="device-item" onclick="addNode('Switch Layer3', 'fa-diagram-project', '#2563eb')">
                    <img class="device-item-image" src="รูปอุปกรณ์/อุปกรณ์ Switch Layer3.png" alt=""> Switch Layer3
                </button>
                <button class="device-item" onclick="addNode('Switch PoS', 'fa-ethernet', '#14b8a6')">
                    <img class="device-item-image" src="รูปอุปกรณ์/switch PoS.png" alt=""> Switch PoS
                </button>
                <button class="device-item" onclick="addNode('Media Converter', 'fa-right-left', '#64748b')">
                    <img class="device-item-image" src="รูปอุปกรณ์/Media-Converter.png" alt=""> Media Converter
                </button>
                <button class="device-item" onclick="addNode('Firewall', 'fa-shield-halved', '#e67e22')">
                    <i class="fa-solid fa-shield-halved" style="color: #e67e22;"></i> Firewall
                </button>
                <button class="device-item" onclick="addNode('Server', 'fa-database', '#2ecc71')">
                    <i class="fa-solid fa-database" style="color: #2ecc71;"></i> Server
                </button>
                <button class="device-item" onclick="addNode('Workstation', 'fa-desktop', '#9b59b6')">
                    <img class="device-item-image" src="รูปอุปกรณ์/คอม.png" alt=""> PC / Client
                </button>
                <button class="device-item" onclick="addNode('Notebook', 'fa-laptop', '#0ea5e9')">
                    <img class="device-item-image" src="รูปอุปกรณ์/noetbook.png" alt=""> Notebook
                </button>
            </div>

            <div class="instructions">
                <details>
                    <summary><i class="fa-regular fa-circle-question"></i> วิธีใช้งาน <span>?</span></summary>
                    <ul>
                        <li><strong>อุปกรณ์:</strong> คลิกเพิ่ม · ลากย้าย · ดับเบิลคลิกแก้ไขข้อมูล</li>
                        <li><strong>สาย:</strong> เลือกชนิดสาย แล้วลากระหว่างอุปกรณ์ · คลิกเส้นเพื่อแก้พอร์ต/VLAN</li>
                        <li><strong>ห้อง:</strong> เปิดโหมดสร้างห้อง · ลากพื้นที่เพื่อย้าย · ลากมุมเพื่อปรับขนาด</li>
                        <li><strong>ข้อความ:</strong> คลิกชื่อห้องหรือ Label เพื่อเลือก แล้วปรับขนาดอักษรจากแถบด้านบนของผัง</li>
                        <li><strong>ผนัง:</strong> คลิกเส้นเพื่อเลือก แล้วลากจุดปลายเพื่อปรับความยาว/ทิศทาง · กด Shift เพื่อล็อกแนว · จุดสีเขียวแสดงตำแหน่งที่ดูดติด</li>
                        <li><strong>ประตู:</strong> คลิกใกล้ผนังเพื่อวางประตูอัตโนมัติ · ปรับมุม 0–360° · กด R พลิกวงสวิง หรือ Shift+R สลับบานพับ</li>
                        <li><strong>สาย:</strong> Shift + คลิกเพื่อเพิ่มจุดหัก · คลิกขวาเพื่อลบจุด · ดับเบิลคลิกเพื่อจัดเส้นอัตโนมัติ</li>
                    </ul>
                </details>
            </div>
        </aside>

        <!-- พื้นที่วาดแผนผัง -->
        <main class="canvas-area" id="canvas-area">
            <div class="zoom-controls" id="zoom-controls" aria-label="ซูมแผนผัง">
                <button id="pdf-area-button" type="button" class="btn btn-secondary pdf-area-button" onclick="togglePdfAreaSelection()" aria-label="เลือกพื้นที่ PDF" aria-pressed="false" title="ลากคลุมส่วนที่ต้องการพิมพ์หรือบันทึกเป็น PDF">
                    <i class="fa-solid fa-crop-simple"></i>
                    <span id="pdf-area-button-label">เลือกพื้นที่ PDF</span>
                </button>
                <span id="pdf-area-status" class="pdf-area-status" aria-live="polite"></span>
                <button id="clear-pdf-area-button" type="button" class="btn btn-secondary clear-pdf-area-button" onclick="clearPdfAreaSelection()" aria-label="ล้างพื้นที่ PDF ที่เลือก" title="ล้างพื้นที่ที่เลือก" hidden>
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <button type="button" class="btn btn-secondary" onclick="adjustZoom(-0.1)" aria-label="ย่อแผนผัง">-</button>
                <button type="button" class="zoom-level" onclick="resetZoom()" id="zoom-level">100%</button>
                <button type="button" class="btn btn-secondary" onclick="adjustZoom(0.1)" aria-label="ขยายแผนผัง">+</button>
                <button id="auto-fit-area-button" type="button" class="btn btn-secondary auto-fit-area-button" onclick="autoFitCanvasArea()" aria-label="จัดพื้นที่พอดีผัง" title="จัดพื้นที่พอดีผัง">
                    <i class="fa-solid fa-expand"></i>
                    <span>จัดพื้นที่พอดีผัง</span>
                </button>
            </div>
            <div id="text-style-toolbar" class="text-style-toolbar" role="group" aria-label="ปรับขนาดข้อความ" hidden onmousedown="event.stopPropagation()" onclick="event.stopPropagation()">
                <span>ขนาดอักษร</span>
                <button type="button" class="btn btn-secondary" onclick="adjustSelectedTextFontSize(-1)" aria-label="ลดขนาดตัวอักษร">−</button>
                <input id="text-font-size" type="number" min="8" max="72" step="1" value="16" aria-label="ขนาดตัวอักษรเป็นพิกเซล" onchange="setSelectedTextFontSize(this.value)">
                <span>px</span>
                <button type="button" class="btn btn-secondary" onclick="adjustSelectedTextFontSize(1)" aria-label="เพิ่มขนาดตัวอักษร">+</button>
            </div>
            <div id="canvas-viewport" title="คลิกซ้ายค้างแล้วลากบนพื้นที่ว่างเพื่อคลุมเลือก จากนั้นลากวัตถุที่เลือกเพื่อย้าย · กด Space + ลากเพื่อเลื่อน · Ctrl + Scroll เพื่อซูม">
                <div id="canvas-scroll-content">
                    <div id="diagram-content">
                        <div id="underlay-layer"></div>
                        <svg id="connections-layer"></svg>
                        <div id="nodes-layer"></div>
                        <div id="title-block" aria-label="Engineering title block"></div>
                        <div id="pdf-area-overlay" aria-hidden="true">
                            <div id="pdf-area-rectangle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="print-preview" aria-hidden="true"></div>

    <!-- หน้าต่าง Modal สำหรับแก้ไขข้อมูล IT Asset -->
    <div id="asset-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2><i class="fa-solid fa-pen-to-square"></i> ข้อมูล IT Asset</h2>
            <form id="asset-form" onsubmit="saveAssetDetails(event)">
                <input type="hidden" id="edit-node-id">
                
                <div class="form-group">
                    <label>ชื่ออุปกรณ์ (Hostname):</label>
                    <input type="text" id="asset-name" required placeholder="เช่น Core-SW-01">
                </div>

                <div class="form-group">
                    <label>ประเภทอุปกรณ์:</label>
                    <input type="text" id="asset-type" readonly>
                </div>
                
                <div class="form-group">
                    <label>IP Address:</label>
                    <input type="text" id="asset-ip" placeholder="เช่น 192.168.1.1">
                </div>

                <div class="form-group">
                    <label>Serial Number (S/N):</label>
                    <input type="text" id="asset-sn" placeholder="ระบุหมายเลขเครื่อง">
                </div>

                <div class="form-group">
                    <label>ยี่ห้อ / รุ่น (Brand / Model):</label>
                    <input type="text" id="asset-model" placeholder="เช่น Cisco Catalyst 2960">
                </div>

                <div class="form-group">
                    <label>สถานที่ติดตั้ง:</label>
                    <input type="text" id="asset-location" placeholder="เช่น ห้อง Server ชั้น 2">
                </div>

                <div class="form-group">
                    <label>หมายเหตุ:</label>
                    <textarea id="asset-note" rows="3" placeholder="เช่น ตู้ Rack A"></textarea>
                </div>

                <div class="modal-actions">
                    <button id="delete-node-button" type="button" class="btn btn-danger" onclick="deleteCurrentNode()">ลบอุปกรณ์นี้</button>
                    <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>

    <div id="connection-modal" class="modal connection-details-modal" role="dialog" aria-modal="true" aria-labelledby="connection-modal-title">
        <div class="modal-content">
            <span class="close-btn" onclick="closeConnectionModal()">&times;</span>
            <h2 id="connection-modal-title"><i class="fa-solid fa-ethernet"></i> รายละเอียดสายเชื่อมต่อ</h2>
            <p id="connection-endpoint-summary" class="connection-endpoint-summary"></p>
            <form id="connection-form" onsubmit="saveConnectionDetails(event)">
                <div class="form-group">
                    <label for="connection-type-display">ชนิดสาย</label>
                    <input id="connection-type-display" type="text" readonly>
                </div>
                <div class="connection-port-fields">
                    <div class="form-group">
                        <label id="connection-from-port-label" for="connection-from-port">พอร์ตต้นทาง</label>
                        <input id="connection-from-port" type="text" maxlength="40" placeholder="เช่น Gi0/1">
                    </div>
                    <div class="form-group">
                        <label id="connection-to-port-label" for="connection-to-port">พอร์ตปลายทาง</label>
                        <input id="connection-to-port" type="text" maxlength="40" placeholder="เช่น LAN">
                    </div>
                </div>
                <div class="connection-port-fields">
                    <div class="form-group">
                        <label for="connection-from-side">ด้านออกจากอุปกรณ์ต้นทาง</label>
                        <select id="connection-from-side">
                            <option value="auto">อัตโนมัติ</option>
                            <option value="top">บน</option>
                            <option value="bottom">ล่าง</option>
                            <option value="left">ซ้าย</option>
                            <option value="right">ขวา</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="connection-to-side">ด้านเข้าอุปกรณ์ปลายทาง</label>
                        <select id="connection-to-side">
                            <option value="auto">อัตโนมัติ</option>
                            <option value="top">บน</option>
                            <option value="bottom">ล่าง</option>
                            <option value="left">ซ้าย</option>
                            <option value="right">ขวา</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="connection-vlan">VLAN</label>
                    <input id="connection-vlan" type="text" maxlength="40" placeholder="เช่น 10 หรือ 10,20">
                </div>
                <div class="connection-modal-actions">
                    <button id="delete-connection-button" type="button" class="btn btn-danger" onclick="deleteCurrentConnection()">ลบสายนี้</button>
                    <div>
                        <button type="button" class="btn btn-secondary" onclick="closeConnectionModal()">ยกเลิก</button>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div id="delete-confirm-modal" class="modal delete-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="delete-confirm-title" aria-describedby="delete-confirm-description" onclick="handleDeleteConfirmBackdrop(event)">
        <div class="delete-confirm-dialog">
            <div class="delete-confirm-icon" aria-hidden="true">
                <i class="fa-solid fa-exclamation"></i>
            </div>
            <h2 id="delete-confirm-title">ยืนยันการลบอุปกรณ์</h2>
            <p id="delete-confirm-description">การดำเนินการนี้จะลบอุปกรณ์และสายที่เชื่อมต่อทั้งหมดออกจากระบบ</p>
            <div class="delete-confirm-actions">
                <button id="cancel-delete-button" type="button" class="delete-confirm-cancel" onclick="cancelDeleteConfirmation()">ยกเลิก</button>
                <button type="button" class="delete-confirm-submit" onclick="confirmDeleteAction()">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i> <span id="delete-confirm-button-label">ลบอุปกรณ์</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ส่วนของ JavaScript ควบคุมการทำงาน -->
    <script>
        let nodes = [];
        let connections = [];
        let walls = [];
        let rooms = [];
        let annotations = [];
        let dimensions = [];
        let selectedRoom = null;
        let selectedAnnotation = null;
        let selectedDimension = null;
        let floors = [];
        let currentFloorId = null;
        let isRoomEraseMode = false;
        let editingFloorId = null;
        let deleteDialogReturnFocus = null;
        let pendingDeleteAction = null;
        let isRoomMode = false;
        let isPdfAreaSelectionMode = false;
        let pdfAreaSelectionStart = null;
        let selectedPdfArea = null;
        let selectedCableType = null;
        let selectedCableRoutingMode = 'auto';
        let selectedNodeId = null;
        let isBranchCableMode = false;
        let activeBranchBusId = null;
        let activeBranchAnchorId = null;
        let activeBranchColorClass = null;
        let activeBranchCableType = null;
        let draggedNode = null;
        let draggedNodeStart = null;
        let draggedNodeMoved = false;
        let isSpacePressed = false;
        let canvasPanning = null;
        let underlayDrag = null;
        let isFreeWallMode = false;
        let isDimensionMode = false;
        let isDoorMode = false;
        let pendingDimensionPoint = null;
        let dimensionPreview = null;
        let freeWallPoints = [];
        let freeWallPreview = null;
        let isAnnotationMode = false;
        let snapToGridEnabled = true;
        let alignmentGuides = { x: null, y: null };
        let movingRoom = null;
        let pendingRoomLabelDrag = null;
        let roomNameEditor = null;
        let resizingRoom = null;
        let movingWall = null;
        let movingWallEndpoint = null;
        let selectedWall = null;
        let activeWallSnapPoint = null;
        let wallSnapIndicator = null;
        let movingAnnotation = null;
        let marqueeSelection = null;
        let marqueeSelected = [];
        let groupMove = null;
        let historyStates = [];
        let historyIndex = -1;
        let historyTimer = null;
        let isRestoringHistory = false;
        let hasUnsavedChanges = false;
        let unsavedChangeRevision = 0;
        let savedDiagramSnapshot = null;
        let pendingConnection = null;
        let pendingRouteEdit = null;
        let pendingRoom = null;
        let editingConnection = null;
        let editingConnectionDetails = null;
        let renderedConnectionPaths = new Map();
        let renderedConnectionTrunkGroups = new Map();
        let selectedTrunkTargetId = null;
        let offsetX = 0, offsetY = 0;
        let zoomLevel = 1;
        const CANVAS_WIDTH = 2000;
        const CANVAS_HEIGHT = 1400;
        const GRID_SIZE = 25;
        const NODE_WIDTH = GRID_SIZE * 2;
        const NODE_HEIGHT = GRID_SIZE;
        const LEGACY_NODE_WIDTH = 90;
        const LEGACY_NODE_HEIGHT = 72;
        const NODE_ICON_SIZE = 24;
        const NODE_ICON_VERTICAL_OFFSET = 0;
        const NODE_ICON_OVERLAP = 5;
        const DOOR_OPENING_WIDTH = 45;
        const DOOR_SNAP_DISTANCE = 20;
        const WALL_SNAP_RADIUS = 12;

        const nodesLayer = document.getElementById('nodes-layer');
        const svgLayer = document.getElementById('connections-layer');
        const canvasArea = document.getElementById('canvas-viewport');
        const canvasScrollContent = document.getElementById('canvas-scroll-content');
        const diagramContent = document.getElementById('diagram-content');
        const pdfAreaOverlay = document.getElementById('pdf-area-overlay');
        const pdfAreaRectangle = document.getElementById('pdf-area-rectangle');
        document.getElementById('zoom-controls').onmousedown = e => e.stopPropagation();
        pdfAreaOverlay.onmousedown = e => startPdfAreaSelection(e);
        nodesLayer.addEventListener('dblclick', event => {
            const nodeElement = event.target.closest && event.target.closest('.network-node');
            if (!nodeElement || !nodesLayer.contains(nodeElement) ||
                isSpacePressed || isPdfAreaSelectionMode || selectedCableType ||
                isRoomMode || isRoomEraseMode || isDoorMode || isFreeWallMode ||
                isDimensionMode || isAnnotationMode) return;
            const node = nodes.find(item => item.id === nodeElement.dataset.id);
            if (!node || node.type === 'Door') return;
            event.preventDefault();
            openModal(node);
        });

        function getSnappedNodePosition(node, x, y) {
            return {
                x: Math.max(0, Math.round(x / GRID_SIZE) * GRID_SIZE),
                y: Math.max(0, Math.round(y / GRID_SIZE) * GRID_SIZE)
            };
        }

        function renderAlignmentGuides(node) {
            alignmentGuides = { x: null, y: null };
            const width = node.width || 120;
            const height = node.height || 80;
            const centerX = node.x + width / 2;
            const centerY = node.y + height / 2;
            const threshold = 7 / zoomLevel;

            nodes.forEach(other => {
                if (other.id === node.id) return;
                const otherWidth = other.width || 120;
                const otherHeight = other.height || 80;
                const otherCenterX = other.x + otherWidth / 2;
                const otherCenterY = other.y + otherHeight / 2;
                if (alignmentGuides.x === null &&
                    Math.abs(centerX - otherCenterX) <= threshold) {
                    alignmentGuides.x = otherCenterX;
                }
                if (alignmentGuides.y === null &&
                    Math.abs(centerY - otherCenterY) <= threshold) {
                    alignmentGuides.y = otherCenterY;
                }
            });

            [alignmentGuides.x, alignmentGuides.y].forEach((guide, index) => {
                if (guide === null) return;
                const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                if (index === 0) {
                    line.setAttribute('x1', guide);
                    line.setAttribute('y1', 0);
                    line.setAttribute('x2', guide);
                    line.setAttribute('y2', getCurrentCanvasHeight());
                } else {
                    line.setAttribute('x1', 0);
                    line.setAttribute('y1', guide);
                    line.setAttribute('x2', getCurrentCanvasWidth());
                    line.setAttribute('y2', guide);
                }
                line.setAttribute('class', 'alignment-guide');
                svgLayer.appendChild(line);
            });
        }

        function findNextGridNodePosition() {
            const nodeWidth = NODE_WIDTH;
            const nodeHeight = NODE_HEIGHT;
            const startX = GRID_SIZE * 4;
            const startY = GRID_SIZE * 4;
            const columnSpacing = GRID_SIZE * 3;
            const rowSpacing = GRID_SIZE * 2;
            const columns = Math.floor((getCurrentCanvasWidth() - startX - nodeWidth) / columnSpacing) + 1;
            const rows = Math.floor((getCurrentCanvasHeight() - startY - nodeHeight) / rowSpacing) + 1;

            for (let index = 0; index < columns * rows; index++) {
                const position = {
                    x: startX + (index % columns) * columnSpacing,
                    y: startY + Math.floor(index / columns) * rowSpacing
                };
                const overlapsNode = nodes.some(node =>
                    position.x < node.x + (node.width || nodeWidth) + 5 &&
                    position.x + nodeWidth + 5 > node.x &&
                    position.y < node.y + (node.height || nodeHeight) + 5 &&
                    position.y + nodeHeight + 5 > node.y
                );
                if (!overlapsNode) return position;
            }
            return null;
        }

        function updatePdfAreaControls() {
            const button = document.getElementById('pdf-area-button');
            const label = document.getElementById('pdf-area-button-label');
            const status = document.getElementById('pdf-area-status');
            const clearButton = document.getElementById('clear-pdf-area-button');
            button.classList.toggle('active-pdf-area-mode', isPdfAreaSelectionMode);
            button.setAttribute('aria-pressed', String(isPdfAreaSelectionMode));
            label.textContent = isPdfAreaSelectionMode
                ? 'ลากคลุมพื้นที่'
                : selectedPdfArea ? 'เลือกใหม่' : 'เลือกพื้นที่ PDF';
            status.textContent = isPdfAreaSelectionMode
                ? 'ลากบนผังเพื่อเลือกพื้นที่พิมพ์'
                : selectedPdfArea ? 'PDF จะส่งออกเฉพาะกรอบสีน้ำเงิน' : '';
            clearButton.hidden = !selectedPdfArea;
        }

        function cancelPdfAreaSelectionMode() {
            isPdfAreaSelectionMode = false;
            pdfAreaSelectionStart = null;
            pdfAreaOverlay.classList.remove('selecting');
            if (!selectedPdfArea) {
                pdfAreaOverlay.classList.remove('active');
                pdfAreaRectangle.classList.remove('visible');
            }
            updatePdfAreaControls();
        }

        function togglePdfAreaSelection() {
            if (isPdfAreaSelectionMode) {
                cancelPdfAreaSelectionMode();
                return;
            }

            resetDrawingModes();
            selectedPdfArea = null;
            pdfAreaRectangle.classList.remove('visible');
            isPdfAreaSelectionMode = true;
            pdfAreaOverlay.classList.add('active', 'selecting');
            updatePdfAreaControls();
        }

        function clearPdfAreaSelection() {
            cancelPdfAreaSelectionMode();
            selectedPdfArea = null;
            pdfAreaOverlay.classList.remove('active');
            pdfAreaRectangle.classList.remove('visible');
            updatePdfAreaControls();
        }

        function applyTheme(theme) {
            document.documentElement.dataset.theme = theme;
            document.getElementById('theme-toggle-icon').className =
                theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            document.getElementById('theme-toggle').setAttribute(
                'aria-label',
                theme === 'dark' ? 'สลับเป็นโหมดสว่าง' : 'สลับเป็นโหมดมืด'
            );
            document.getElementById('blueprint-toggle').classList.toggle('active', theme === 'blueprint');
        }

        function toggleDeviceLabels() {
            const button = document.getElementById('device-label-toggle');
            const visible = !document.body.classList.contains('show-device-labels');
            document.body.classList.toggle('show-device-labels', visible);
            button.setAttribute('aria-pressed', String(visible));
            button.title = visible ? 'ซ่อนชื่ออุปกรณ์ทั้งหมด' : 'แสดงชื่ออุปกรณ์ทั้งหมด';
            button.querySelector('span').textContent = visible ? 'ซ่อนชื่อ' : 'แสดงชื่อ';
        }

        function toggleTheme() {
            const current = document.documentElement.dataset.theme;
            const nextTheme = current === 'dark' ? 'light' : 'dark';
            localStorage.setItem('netasset-theme', nextTheme);
            applyTheme(nextTheme);
        }

        function toggleThemeMode(theme) {
            const current = document.documentElement.dataset.theme;
            const nextTheme = theme === 'blueprint' && current !== 'blueprint'
                ? 'blueprint'
                : 'light';
            localStorage.setItem('netasset-theme', nextTheme);
            applyTheme(nextTheme);
            renderAll();
        }

        function toggleSidebar() {
            document.body.classList.toggle('sidebar-collapsed');
            const collapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('netasset-sidebar', collapsed ? 'collapsed' : 'expanded');
        }

        function initializeInterface() {
            const savedTheme = localStorage.getItem('netasset-theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            applyTheme(savedTheme || (prefersDark ? 'dark' : 'light'));
            if (localStorage.getItem('netasset-sidebar') === 'collapsed') {
                document.body.classList.add('sidebar-collapsed');
            }
        }

        // โหลดข้อมูลเมื่อเปิดหน้าเว็บ
        window.onload = () => {
            initializeInterface();
            loadDiagram();
        };
        applyZoom();

        // เพิ่มอุปกรณ์ใหม่ลงบนผัง
        function addNode(type, icon, color) {
            let position = findNextGridNodePosition();
            if (!position) {
                const floor = getCurrentFloor();
                if (!floor) throw new Error('ไม่พบชั้นปัจจุบันสำหรับขยายพื้นที่');
                while (!position) {
                    floor.canvasWidth = getCurrentCanvasWidth() + 500;
                    applyZoom();
                    position = findNextGridNodePosition();
                    if (!position) {
                        floor.canvasHeight = getCurrentCanvasHeight() + 500;
                        applyZoom();
                        position = findNextGridNodePosition();
                    }
                }
            }
            const id = 'node_' + Date.now();
            const newNode = {
                id: id,
                type: type,
                icon: icon,
                color: color,
                x: position.x,
                y: position.y,
                width: NODE_WIDTH,
                height: NODE_HEIGHT,
                rotation: 0,
                asset: {
                    name: type + '-' + (nodes.length + 1),
                    ip: '192.168.1.x',
                    sn: '',
                    model: '',
                    note: ''
                },
                image: getDeviceImagePath(type)
            };
            nodes.push(newNode);
            renderAll();
        }

        // วาดอุปกรณ์และเส้นทั้งหมดใหม่
        function renderAll() {
            nodesLayer.innerHTML = '';
            svgLayer.innerHTML = '';
            wallSnapIndicator = null;
            diagramContent.querySelectorAll('.room-label-edit-button')
                .forEach(button => button.remove());
            renderUnderlay();
            renderTitleBlock();

            // วาดพื้นที่ห้องและผนังไว้ใต้สายและอุปกรณ์
            rooms.forEach((room, index) => {
                const polygon = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
                polygon.setAttribute('points', room.points.map(point => point.x + ',' + point.y).join(' '));
                const canMoveRoom = !isRoomEraseMode && !isRoomMode;
                polygon.setAttribute(
                    'class',
                    'room-area' +
                    (marqueeSelected.some(item => item.type === 'room' && item.value === room)
                        ? ' marquee-selected' : '') +
                    (isRoomEraseMode ? ' room-erasable' : canMoveRoom ? ' room-movable' : '')
                );
                polygon.dataset.roomId = room.id;
                polygon.onclick = e => {
                    if (!isRoomEraseMode) return;
                    e.stopPropagation();
                    eraseRoom(room.id);
                };
                polygon.onmousedown = e => startRoomMove(e, room);
                svgLayer.appendChild(polygon);

                const bounds = getRoomBounds(room);
                const label = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                label.setAttribute('x', bounds.minX + 8);
                label.setAttribute('y', bounds.minY + 18);
                label.setAttribute(
                    'class',
                    'room-label' + (!isRoomEraseMode ? ' room-movable' : '') +
                    (selectedRoom === room ? ' selected-room-label' : '')
                );
                label.dataset.roomId = room.id;
                label.textContent = room.name || ('ห้อง ' + (index + 1));
                label.style.fontSize = (room.fontSize || 16) + 'px';
                label.setAttribute('aria-label', 'ชื่อห้อง ' + label.textContent);
                label.onmousedown = e => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (e.button === 0 && !isAnnotationMode &&
                        !isRoomMode && !isRoomEraseMode && !isDoorMode) {
                        pendingRoomLabelDrag = {
                            room,
                            clientX: e.clientX,
                            clientY: e.clientY
                        };
                    }
                };
                label.onclick = e => {
                    e.preventDefault();
                    e.stopPropagation();
                    selectedRoom = room;
                    selectedAnnotation = null;
                    selectedDimension = null;
                    selectedNodeId = null;
                    selectedWall = null;
                    marqueeSelected = [];
                    svgLayer.querySelectorAll('.room-label.selected-room-label')
                        .forEach(item => item.classList.remove('selected-room-label'));
                    label.classList.add('selected-room-label');
                    syncTextStyleToolbar();
                };
                label.ondblclick = e => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (isAnnotationMode) {
                        isAnnotationMode = false;
                        document.getElementById('annotation-button')
                            .classList.remove('active-drawing-mode');
                    }
                    beginRoomNameEdit(room);
                };
                svgLayer.appendChild(label);

                const labelBox = label.getBBox();
                const editButton = document.createElement('button');
                editButton.type = 'button';
                editButton.className = 'room-label-edit-button';
                editButton.dataset.roomId = String(room.id);
                editButton.setAttribute('aria-label', 'แก้ไขชื่อ ' + label.textContent);
                editButton.title = 'แก้ไขชื่อห้อง';
                editButton.innerHTML = '<i class="fa-solid fa-pen" aria-hidden="true"></i>';
                editButton.style.left = (labelBox.x + labelBox.width + 4) + 'px';
                editButton.style.top =
                    (labelBox.y + (labelBox.height - 18) / 2) + 'px';
                let hideEditButtonTimer = null;
                const showEditButton = () => {
                    if (hideEditButtonTimer) clearTimeout(hideEditButtonTimer);
                    editButton.classList.add('visible');
                };
                const hideEditButton = () => {
                    if (hideEditButtonTimer) clearTimeout(hideEditButtonTimer);
                    hideEditButtonTimer = setTimeout(() => {
                        if (!editButton.matches(':hover') && !label.matches(':hover')) {
                            editButton.classList.remove('visible');
                        }
                    }, 120);
                };
                label.onmouseenter = showEditButton;
                label.onmouseleave = hideEditButton;
                editButton.onmouseenter = showEditButton;
                editButton.onmouseleave = hideEditButton;
                editButton.onmousedown = e => {
                    e.preventDefault();
                    e.stopPropagation();
                };
                editButton.onclick = e => {
                    e.preventDefault();
                    e.stopPropagation();
                    beginRoomNameEdit(room);
                };
                diagramContent.appendChild(editButton);
            });

            walls.forEach(renderWallWithDoorOpenings);

            renderDimensionsAndAnnotations();

            // วาดเส้นเชื่อมต่ออุปกรณ์
            renderedConnectionPaths = new Map();
            renderedConnectionTrunkGroups = buildConnectionTrunkGroups();
            prepareConnectionTrunkGroups();
            const routeHandles = [];
            connections.forEach((conn, index) => {
                const source = nodes.find(n => n.id === conn.from);
                const target = nodes.find(n => n.id === conn.to);
                if (source && target) {
                    const trunkGroup = renderedConnectionTrunkGroups.get(conn);
                    const geometry = trunkGroup
                        ? trunkGroup.branchGeometries.get(conn)
                        : getConnectionGeometry(
                            conn,
                            source,
                            target,
                            getOccupiedCableObstacles(conn)
                        );
                    const line = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    line.setAttribute('d', getConnectionPath(geometry.points));
                    line.dataset.connectionIndex = String(index);
                    if (trunkGroup) line.dataset.trunkTargetId = String(trunkGroup.targetId);
                    const isTrunkGroupSelected = trunkGroup &&
                        (selectedNodeId === trunkGroup.targetId ||
                            selectedTrunkTargetId === trunkGroup.targetId);
                    line.setAttribute(
                        'class',
                        'connection-line ' + getConnectionColorClass(conn, source, target) +
                        (trunkGroup ? ' connection-branch' : '') +
                        (isTrunkGroupSelected ? ' connection-trunk-selected' : '')
                    );
                    const connectionSummary = getConnectionSummary(conn, source, target);
                    line.setAttribute(
                        'aria-label',
                        connectionSummary + '; คลิกเพื่อแก้ไขรายละเอียดหรือลบสาย'
                    );
                    line.setAttribute(
                        'title',
                        connectionSummary + '; คลิกเพื่อแก้ไขรายละเอียดหรือลบสาย'
                    );
                    
                    line.onmousedown = e => {
                        if (e.shiftKey) return;
                        if (trunkGroup) {
                            e.stopPropagation();
                            return;
                        }
                        startConnectionRouteDrag(e, conn, line, geometry);
                    };
                    line.onclick = e => {
                        if (line.dataset.suppressClick === 'true') {
                            line.dataset.suppressClick = 'false';
                            return;
                        }
                        if (e.shiftKey) {
                            if (!trunkGroup && !isRoomMode && !isRoomEraseMode) {
                                addConnectionRoutePoint(conn, geometry, e);
                            }
                            return;
                        }
                        openConnectionModal(conn);
                    };
                    svgLayer.appendChild(line);
                    addConnectionCableLabels(conn, geometry);
                    renderedConnectionPaths.set(
                        conn,
                        getConnectionObstacles(geometry.routingPoints || geometry.points)
                    );
                    if (trunkGroup) trunkGroup.branchElements.set(conn, line);

                    const firstBusConnectionIndex = conn.busId
                        ? connections.findIndex(item => item.busId === conn.busId)
                        : index;
                    if (trunkGroup || isRoomMode || isRoomEraseMode ||
                        index !== firstBusConnectionIndex) return;

                    const handles = geometry.routes.map((route, routeIndex) => {
                        const handle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                        handle.setAttribute('cx', route.x);
                        handle.setAttribute('cy', route.y);
                        handle.setAttribute('r', 6);
                        handle.setAttribute('class', 'connection-route-handle');
                        handle.dataset.connectionIndex = String(index);
                        handle.dataset.routeIndex = String(routeIndex);
                        handle.setAttribute('aria-label', 'ลากเพื่อปรับแนวสาย; คลิกขวาเพื่อลบจุดหัก; ดับเบิลคลิกเพื่อจัดสายอัตโนมัติ');
                        handle.setAttribute('title', 'ลากเพื่อปรับแนวสาย; คลิกขวาเพื่อลบจุดหัก; ดับเบิลคลิกเพื่อจัดสายอัตโนมัติ');
                        handle.onmousedown = e => {
                            if (e.detail >= 2) {
                                resetConnectionRoute(e, conn);
                                return;
                            }
                            startConnectionRouteEdit(e, conn, line, handles, routeIndex, geometry);
                        };
                        handle.oncontextmenu = e =>
                            removeConnectionRoutePoint(e, conn, routeIndex, geometry);
                        handle.onclick = e => e.stopPropagation();
                        routeHandles.push(handle);
                        return handle;
                    });
                }
            });
            routeHandles.forEach(handle => svgLayer.appendChild(handle));
            Array.from(new Set(renderedConnectionTrunkGroups.values()))
                .forEach(renderConnectionTrunkGroup);

            if (!isRoomMode && !isRoomEraseMode) {
                rooms.forEach(room => {
                    const bounds = getRoomBounds(room);
                    const handle = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
                    handle.setAttribute('x', bounds.maxX - 7);
                    handle.setAttribute('y', bounds.maxY - 7);
                    handle.setAttribute('width', 14);
                    handle.setAttribute('height', 14);
                    handle.setAttribute('rx', 3);
                    handle.setAttribute('class', 'room-resize-handle');
                    handle.setAttribute('aria-label', 'ปรับขนาดห้อง');
                    handle.dataset.roomId = room.id;
                    handle.onmousedown = e => startRoomResize(e, room);
                    svgLayer.appendChild(handle);
                });
            }

            // 2. วาดกล่องอุปกรณ์ (Nodes)
            nodes.forEach(node => {
                const el = document.createElement('div');
                el.className = 'network-node';
                const isDoorNode = node.type === 'Door';
                if (isDoorNode) el.classList.add('architectural-door-node');
                if (selectedNodeId === node.id || isMarqueeSelected('node', node)) {
                    el.classList.add('selected');
                }
                if (selectedCableType) el.classList.add('cable-connect-enabled');
                if (isRoomMode) el.classList.add('room-mode-enabled');
                if (isRoomEraseMode) el.classList.add('room-erase-mode-enabled');
                el.style.left = isDoorNode
                    ? (node.x + ((node.width || 120) - 90) / 2) + 'px'
                    : (node.x + ((node.width || 120) - NODE_WIDTH) / 2) + 'px';
                el.style.top = isDoorNode
                    ? (node.y + ((node.height || 80) - 90) / 2) + 'px'
                    : (node.y + ((node.height || 80) - NODE_HEIGHT) / 2) + 'px';
                el.style.width = isDoorNode ? '90px' : NODE_WIDTH + 'px';
                el.style.height = isDoorNode ? '90px' : NODE_HEIGHT + 'px';
                el.dataset.id = node.id;
                el.tabIndex = 0;

                if (isDoorNode) {
                    renderDoorSymbol(el, node);
                } else if (node.image || getDeviceImagePath(node.type)) {
                    const imagePath = node.image || getDeviceImagePath(node.type);
                    const image = document.createElement('img');
                    image.className = 'node-image';
                    image.src = imagePath;
                    image.alt = '';
                    image.draggable = false;
                    image.style.transform = 'rotate(' + (node.rotation || 0) + 'deg)';
                    el.appendChild(image);
                } else {
                    const icon = document.createElement('div');
                    icon.className = 'node-icon';
                    icon.style.color = node.color;
                    icon.style.transform = 'rotate(' + (node.rotation || 0) + 'deg)';
                    icon.innerHTML = '<i class="fa-solid ' + node.icon + '"></i>';
                    el.appendChild(icon);
                }
                if (!isDoorNode) {
                    const title = document.createElement('div');
                    title.className = 'node-title';
                    title.textContent = getNodeDisplayName(node);
                    el.appendChild(title);

                    const tooltip = document.createElement('div');
                    tooltip.className = 'node-tooltip';
                    const tooltipName = document.createElement('strong');
                    tooltipName.textContent = getNodeDisplayName(node);
                    tooltip.appendChild(tooltipName);
                    const asset = node.asset || {};
                    [asset.ip, asset.model, asset.sn, asset.location, asset.note]
                        .filter(value => typeof value === 'string' && value.trim())
                        .forEach(value => {
                            const detail = document.createElement('span');
                            detail.textContent = value.trim();
                            tooltip.appendChild(detail);
                        });
                    el.appendChild(tooltip);
                    el.setAttribute(
                        'aria-label',
                        [getNodeDisplayName(node), asset.ip, asset.model, asset.sn, asset.location, asset.note]
                            .filter(value => typeof value === 'string' && value.trim())
                            .join(', ')
                    );
                }

                // Event สำหรับลากวาง (Drag & Drop)
                el.onmousedown = (e) => startDrag(e, node);

                nodesLayer.appendChild(el);
            });
            renderWallEndpointHandles();
            updateWallSnapIndicator();
            syncDoorRotationControl();
            syncTextStyleToolbar();
            scheduleHistorySnapshot();
        }

        function findNearestWallProjection(point) {
            let nearest = null;
            walls.forEach(wall => {
                const deltaX = wall.x2 - wall.x1;
                const deltaY = wall.y2 - wall.y1;
                const length = Math.hypot(deltaX, deltaY);
                if (!length) return;
                const unitX = deltaX / length;
                const unitY = deltaY / length;
                const projectedDistance = Math.max(0, Math.min(
                    length,
                    (point.x - wall.x1) * unitX + (point.y - wall.y1) * unitY
                ));
                const projected = {
                    x: wall.x1 + unitX * projectedDistance,
                    y: wall.y1 + unitY * projectedDistance
                };
                const distance = Math.hypot(point.x - projected.x, point.y - projected.y);
                if (!nearest || distance < nearest.distance) {
                    const angle = (Math.atan2(deltaY, deltaX) * 180 / Math.PI + 360) % 360;
                    nearest = {
                        wall,
                        point: projected,
                        distance,
                        distanceAlong: projectedDistance,
                        angle
                    };
                }
            });
            return nearest;
        }

        function getDoorWallOpenings(wall) {
            const length = Math.hypot(wall.x2 - wall.x1, wall.y2 - wall.y1);
            if (!length) return [];
            return nodes.filter(node => node.type === 'Door').reduce((openings, door) => {
                const projection = findNearestWallProjection(getNodeCenter(door));
                if (!projection || projection.wall !== wall ||
                    projection.distance > DOOR_SNAP_DISTANCE) return openings;
                const legacySnapped = door.wallSnapped == null && projection.distance <= 1.5;
                if (door.wallSnapped !== true && !legacySnapped) return openings;
                openings.push({
                    start: Math.max(0, projection.distanceAlong - DOOR_OPENING_WIDTH / 2),
                    end: Math.min(length, projection.distanceAlong + DOOR_OPENING_WIDTH / 2)
                });
                return openings;
            }, []);
        }

        function snapDoorNodeToNearestWall(door, point) {
            const projection = findNearestWallProjection(point);
            if (!projection || projection.distance > DOOR_SNAP_DISTANCE) {
                door.wallSnapped = false;
                return false;
            }
            const width = door.width || 120;
            const height = door.height || 80;
            door.x = projection.point.x - width / 2;
            door.y = projection.point.y - height / 2;
            door.rotation = projection.angle;
            door.wallSnapped = true;
            return true;
        }

        function getDoorsSnappedToWalls(targetWalls) {
            return nodes.reduce((attachedDoors, door) => {
                if (door.type !== 'Door') return attachedDoors;
                const projection = findNearestWallProjection(getNodeCenter(door));
                if (!projection || !targetWalls.includes(projection.wall) ||
                    projection.distance > DOOR_SNAP_DISTANCE) return attachedDoors;
                const legacySnapped = door.wallSnapped == null && projection.distance <= 1.5;
                if (door.wallSnapped !== true && !legacySnapped) return attachedDoors;
                attachedDoors.push({ door, x: door.x, y: door.y, wall: projection.wall });
                return attachedDoors;
            }, []);
        }

        function renderWallWithDoorOpenings(wall) {
            const deltaX = wall.x2 - wall.x1;
            const deltaY = wall.y2 - wall.y1;
            const length = Math.hypot(deltaX, deltaY);
            if (!length) {
                appendWallSegment(wall, wall.x1, wall.y1, wall.x2, wall.y2);
                return;
            }

            const openings = getDoorWallOpenings(wall);
            openings.sort((first, second) => first.start - second.start);

            let cursor = 0;
            openings.forEach(opening => {
                if (opening.start > cursor) {
                    const startRatio = cursor / length;
                    const endRatio = opening.start / length;
                    appendWallSegment(
                        wall,
                        wall.x1 + deltaX * startRatio,
                        wall.y1 + deltaY * startRatio,
                        wall.x1 + deltaX * endRatio,
                        wall.y1 + deltaY * endRatio
                    );
                }
                cursor = Math.max(cursor, opening.end);
            });
            if (cursor < length) {
                const startRatio = cursor / length;
                appendWallSegment(
                    wall,
                    wall.x1 + deltaX * startRatio,
                    wall.y1 + deltaY * startRatio,
                    wall.x2,
                    wall.y2
                );
            }
        }

        function appendWallSegment(wall, x1, y1, x2, y2) {
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', x1);
            line.setAttribute('y1', y1);
            line.setAttribute('x2', x2);
            line.setAttribute('y2', y2);
            line.setAttribute('class', 'room-wall' + (wall.type === 'free' ? ' free-wall' : '') +
                (selectedWall === wall ? ' selected-wall' : '') +
                (isMarqueeSelected('wall', wall) ? ' marquee-selected' : ''));
            line.dataset.wallIndex = String(walls.indexOf(wall));
            line.onclick = event => {
                event.stopPropagation();
                if (isDoorMode) {
                    placeDoorSymbol(getCanvasPoint(event.clientX, event.clientY));
                    return;
                }
                if (!isRoomEraseMode) return;
                eraseWall(wall);
            };
            line.onmousedown = event => startWallMove(event, wall);
            svgLayer.appendChild(line);
        }

        function renderWallEndpointHandles() {
            if (!selectedWall || isRoomMode || isRoomEraseMode ||
                isDoorMode || isFreeWallMode || selectedCableType ||
                !walls.includes(selectedWall)) return;
            [
                { endpoint: 'start', x: selectedWall.x1, y: selectedWall.y1 },
                { endpoint: 'end', x: selectedWall.x2, y: selectedWall.y2 }
            ].forEach(item => {
                const handle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                handle.setAttribute('cx', item.x);
                handle.setAttribute('cy', item.y);
                handle.setAttribute('r', 6);
                handle.setAttribute('class', 'wall-endpoint-handle');
                handle.setAttribute('aria-label', 'ลากเพื่อปรับปลายเส้นผนัง');
                handle.dataset.endpoint = item.endpoint;
                handle.onmousedown = event =>
                    startWallEndpointDrag(event, selectedWall, item.endpoint);
                svgLayer.appendChild(handle);
            });
        }

        function updateWallSnapIndicator() {
            if (!activeWallSnapPoint) {
                if (wallSnapIndicator && wallSnapIndicator.isConnected) {
                    wallSnapIndicator.remove();
                }
                wallSnapIndicator = null;
                return;
            }
            if (!wallSnapIndicator || !wallSnapIndicator.isConnected) {
                wallSnapIndicator = document.createElementNS(
                    'http://www.w3.org/2000/svg',
                    'circle'
                );
                wallSnapIndicator.setAttribute('r', 5);
                wallSnapIndicator.setAttribute('class', 'wall-snap-highlight');
                wallSnapIndicator.setAttribute('aria-hidden', 'true');
                svgLayer.appendChild(wallSnapIndicator);
            }
            wallSnapIndicator.setAttribute('cx', activeWallSnapPoint.x);
            wallSnapIndicator.setAttribute('cy', activeWallSnapPoint.y);
        }

        function getWallEndpointReferences(wall, endpoint) {
            const point = endpoint === 'start'
                ? { x: wall.x1, y: wall.y1 }
                : { x: wall.x2, y: wall.y2 };
            const wallEndpoints = [];
            const roomPoints = [];
            walls.forEach(candidate => {
                if (samePoint({ x: candidate.x1, y: candidate.y1 }, point)) {
                    wallEndpoints.push({ wall: candidate, endpoint: 'start' });
                }
                if (samePoint({ x: candidate.x2, y: candidate.y2 }, point)) {
                    wallEndpoints.push({ wall: candidate, endpoint: 'end' });
                }
            });
            rooms.forEach(room => room.points.forEach((roomPoint, index) => {
                if (samePoint(roomPoint, point)) roomPoints.push({ room, index });
            }));
            return { point, wallEndpoints, roomPoints };
        }

        function startWallEndpointDrag(event, wall, endpoint) {
            if (event.button !== 0 || isRoomMode || isRoomEraseMode ||
                isDoorMode || isFreeWallMode || selectedCableType) return;
            event.preventDefault();
            event.stopPropagation();
            selectedWall = wall;
            selectedRoom = null;
            selectedAnnotation = null;
            selectedDimension = null;
            selectedNodeId = null;
            marqueeSelected = [];
            const references = getWallEndpointReferences(wall, endpoint);
            const connectedWalls = new Set(
                references.wallEndpoints.map(reference => reference.wall)
            );
            movingWallEndpoint = {
                wall,
                endpoint,
                opposite: endpoint === 'start'
                    ? { x: wall.x2, y: wall.y2 }
                    : { x: wall.x1, y: wall.y1 },
                wallEndpoints: references.wallEndpoints,
                roomPoints: references.roomPoints,
                connectedWalls,
                attachedDoors: getDoorsSnappedToWalls(Array.from(connectedWalls))
            };
            syncTextStyleToolbar();
        }

        function syncDoorRotationControl() {
            const controls = document.getElementById('door-rotation-controls');
            const input = document.getElementById('door-rotation-input');
            const numberInput = document.getElementById('door-rotation-number');
            const value = document.getElementById('door-rotation-value');
            const flipHingeButton = document.getElementById('door-flip-hinge-button');
            const flipSwingButton = document.getElementById('door-flip-swing-button');
            if (!controls || !input || !numberInput || !value ||
                !flipHingeButton || !flipSwingButton) return;
            const selectedDoor = nodes.find(node =>
                node.id === selectedNodeId && node.type === 'Door'
            );
            controls.hidden = !selectedDoor;
            flipHingeButton.classList.toggle(
                'active',
                Boolean(selectedDoor && selectedDoor.flipHinge)
            );
            flipHingeButton.setAttribute(
                'aria-pressed',
                String(Boolean(selectedDoor && selectedDoor.flipHinge))
            );
            flipSwingButton.classList.toggle(
                'active',
                Boolean(selectedDoor && selectedDoor.flipSwing)
            );
            flipSwingButton.setAttribute(
                'aria-pressed',
                String(Boolean(selectedDoor && selectedDoor.flipSwing))
            );
            if (!selectedDoor) return;
            const angle = Math.max(0, Math.min(360, Number(selectedDoor.rotation) || 0));
            input.value = String(angle);
            numberInput.value = String(angle);
            value.textContent = angle + '°';
        }

        function toggleSelectedDoorFlip(flipType) {
            const selectedDoor = nodes.find(node =>
                node.id === selectedNodeId && node.type === 'Door'
            );
            if (!selectedDoor) return;
            const property = flipType === 'hinge' ? 'flipHinge' : 'flipSwing';
            selectedDoor[property] = !selectedDoor[property];
            renderAll();
        }

        function setSelectedDoorRotation(value) {
            const selectedDoor = nodes.find(node =>
                node.id === selectedNodeId && node.type === 'Door'
            );
            if (!selectedDoor || String(value).trim() === '') return;
            const requestedAngle = Number(value);
            if (!Number.isFinite(requestedAngle)) return;
            const angle = Math.round(Math.max(0, Math.min(360, requestedAngle)));
            selectedDoor.rotation = angle;
            document.getElementById('door-rotation-value').textContent = angle + '°';
            document.getElementById('door-rotation-input').value = String(angle);
            renderAll();
        }

        function renderDoorSymbol(container, node) {
            const symbol = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            symbol.setAttribute('class', 'door-symbol');
            symbol.setAttribute('viewBox', '0 0 90 90');
            symbol.setAttribute('role', 'img');
            symbol.setAttribute('aria-label', 'บานประตูและเส้นโค้งวงสวิง');
            symbol.style.transform = 'rotate(' + (node.rotation || 0) + 'deg)';
            const group = document.createElementNS('http://www.w3.org/2000/svg', 'g');
            if (node.flipSwing && node.flipHinge) {
                group.setAttribute('transform', 'translate(90 90) scale(-1 -1)');
            } else if (node.flipSwing) {
                group.setAttribute('transform', 'translate(0 90) scale(1 -1)');
            } else if (node.flipHinge) {
                group.setAttribute('transform', 'translate(90 0) scale(-1 1)');
            }
            const leaf = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            leaf.setAttribute('x1', '22.5');
            leaf.setAttribute('y1', '45');
            leaf.setAttribute('x2', '22.5');
            leaf.setAttribute('y2', '0');
            const curve = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            curve.setAttribute('d', 'M 22.5 0 A 45 45 0 0 1 67.5 45');
            group.appendChild(leaf);
            group.appendChild(curve);
            symbol.appendChild(group);
            container.appendChild(symbol);
        }

        function getDiagramHistorySnapshot() {
            return JSON.stringify({
                nodes,
                connections,
                walls,
                rooms,
                annotations,
                dimensions,
                canvasWidth: getCurrentCanvasWidth(),
                canvasHeight: getCurrentCanvasHeight()
            });
        }

        function markDiagramChanged() {
            hasUnsavedChanges = true;
            unsavedChangeRevision++;
        }

        function getDiagramSaveData() {
            saveCurrentFloor();
            return { floors, currentFloorId, nodes, connections, walls, rooms };
        }

        function getDiagramSaveSnapshot() {
            return JSON.stringify(getDiagramSaveData());
        }

        function refreshUnsavedChanges() {
            if (savedDiagramSnapshot === null) return;
            hasUnsavedChanges = getDiagramSaveSnapshot() !== savedDiagramSnapshot;
        }

        window.addEventListener('beforeunload', event => {
            refreshUnsavedChanges();
            if (!hasUnsavedChanges) return;
            event.preventDefault();
            event.returnValue = '';
        });

        function updateHistoryButtons() {
            document.getElementById('undo-button').disabled = historyIndex <= 0;
            document.getElementById('redo-button').disabled =
                historyIndex < 0 || historyIndex >= historyStates.length - 1;
        }

        function resetDiagramHistory() {
            if (historyTimer) clearTimeout(historyTimer);
            historyTimer = null;
            historyStates = [getDiagramHistorySnapshot()];
            historyIndex = 0;
            updateHistoryButtons();
        }

        function scheduleHistorySnapshot() {
            if (isRestoringHistory) return;
            if (historyIndex >= 0 &&
                historyStates[historyIndex] !== getDiagramHistorySnapshot()) {
                markDiagramChanged();
            }
            if (historyTimer) clearTimeout(historyTimer);
            historyTimer = setTimeout(commitHistorySnapshot, 250);
        }

        function commitHistorySnapshot() {
            historyTimer = null;
            const snapshot = getDiagramHistorySnapshot();
            if (snapshot === historyStates[historyIndex]) return;
            historyStates = historyStates.slice(0, historyIndex + 1);
            historyStates.push(snapshot);
            if (historyStates.length > 30) historyStates.shift();
            historyIndex = historyStates.length - 1;
            updateHistoryButtons();
        }

        function restoreHistorySnapshot() {
            if (historyIndex < 0 || historyIndex >= historyStates.length) return;
            isRestoringHistory = true;
            try {
                const snapshot = JSON.parse(historyStates[historyIndex]);
                nodes = snapshot.nodes;
                connections = snapshot.connections;
                walls = snapshot.walls;
                rooms = snapshot.rooms;
                annotations = snapshot.annotations;
                dimensions = snapshot.dimensions;
                const floor = getCurrentFloor();
                if (floor) {
                    floor.canvasWidth = Number.isFinite(snapshot.canvasWidth)
                        ? snapshot.canvasWidth
                        : CANVAS_WIDTH;
                    floor.canvasHeight = Number.isFinite(snapshot.canvasHeight)
                        ? snapshot.canvasHeight
                        : CANVAS_HEIGHT;
                }
                selectedNodeId = null;
                selectedWall = null;
                selectedAnnotation = null;
                selectedDimension = null;
                marqueeSelected = [];
                saveCurrentFloor();
                applyZoom();
                renderAll();
                refreshUnsavedChanges();
            } finally {
                isRestoringHistory = false;
                updateHistoryButtons();
            }
        }

        function undoDiagram() {
            if (historyTimer) commitHistorySnapshot();
            if (historyIndex <= 0) return;
            historyIndex--;
            restoreHistorySnapshot();
        }

        function redoDiagram() {
            if (historyTimer) commitHistorySnapshot();
            if (historyIndex >= historyStates.length - 1) return;
            historyIndex++;
            restoreHistorySnapshot();
        }

        function renderDimensionsAndAnnotations() {
            dimensions.forEach(dimension => {
                const start = dimension.start;
                const end = dimension.end;
                if (!start || !end) return;
                const isSelected = selectedDimension === dimension;
                const hitArea = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                hitArea.setAttribute('x1', start.x);
                hitArea.setAttribute('y1', start.y);
                hitArea.setAttribute('x2', end.x);
                hitArea.setAttribute('y2', end.y);
                hitArea.setAttribute('class', 'dimension-hit-area');
                makeDimensionInteractive(hitArea, dimension);
                svgLayer.appendChild(hitArea);

                const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                line.setAttribute('x1', start.x);
                line.setAttribute('y1', start.y);
                line.setAttribute('x2', end.x);
                line.setAttribute('y2', end.y);
                line.setAttribute('class', 'dimension-line' +
                    (isSelected ? ' selected-dimension-line' : ''));
                makeDimensionInteractive(line, dimension);
                svgLayer.appendChild(line);

                const angle = Math.atan2(end.y - start.y, end.x - start.x);
                [start, end].forEach(point => {
                    const tick = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    tick.setAttribute('x1', point.x - Math.sin(angle) * 7);
                    tick.setAttribute('y1', point.y + Math.cos(angle) * 7);
                    tick.setAttribute('x2', point.x + Math.sin(angle) * 7);
                    tick.setAttribute('y2', point.y - Math.cos(angle) * 7);
                    tick.setAttribute('class', 'dimension-line');
                    if (isSelected) tick.classList.add('selected-dimension-line');
                    makeDimensionInteractive(tick, dimension);
                    svgLayer.appendChild(tick);
                });
                const meters = calculateDimensionMeters(dimension);
                const label = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                label.setAttribute('x', (start.x + end.x) / 2);
                label.setAttribute('y', (start.y + end.y) / 2 - 7);
                label.setAttribute('class', 'dimension-label' +
                    (isSelected ? ' selected-dimension-label' : ''));
                label.setAttribute('text-anchor', 'middle');
                label.textContent = meters.toFixed(2) + ' m';
                makeDimensionInteractive(label, dimension);
                svgLayer.appendChild(label);
            });

            annotations.forEach(annotation => {
                const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                text.setAttribute('x', annotation.x);
                text.setAttribute('y', annotation.y);
                text.setAttribute('class', 'text-annotation');
                if (selectedAnnotation === annotation) text.classList.add('selected-annotation');
                text.dataset.annotationIndex = String(annotations.indexOf(annotation));
                if (isMarqueeSelected('annotation', annotation)) {
                    text.classList.add('marquee-selected');
                }
                text.setAttribute('font-size', annotation.size || 14);
                text.textContent = annotation.text;
                text.onmousedown = event => startAnnotationMove(event, annotation);
                text.onclick = event => {
                    event.stopPropagation();
                    marqueeSelected = [];
                    selectedNodeId = null;
                    selectedWall = null;
                    selectedRoom = null;
                    selectedAnnotation = annotation;
                    selectedDimension = null;
                    renderAll();
                };
                text.oncontextmenu = event => {
                    event.preventDefault();
                    event.stopPropagation();
                    annotations = annotations.filter(item => item !== annotation);
                    if (selectedAnnotation === annotation) selectedAnnotation = null;
                    renderAll();
                };
                text.ondblclick = event => {
                    event.preventDefault();
                    editTextAnnotation(annotation);
                };
                svgLayer.appendChild(text);
            });
        }

        function makeDimensionInteractive(element, dimension) {
            element.onmousedown = event => event.stopPropagation();
            element.onclick = event => {
                event.stopPropagation();
                if (isRoomEraseMode) {
                    dimensions = dimensions.filter(item => item !== dimension);
                    if (selectedDimension === dimension) selectedDimension = null;
                    saveCurrentFloor();
                    renderAll();
                    return;
                }
                selectedNodeId = null;
                selectedWall = null;
                selectedRoom = null;
                selectedAnnotation = null;
                selectedDimension = dimension;
                marqueeSelected = [];
                renderAll();
            };
        }

        function calculateDimensionMeters(dimension) {
            const floor = getCurrentFloor();
            const metersPerCell = floor && floor.gridMetersPerCell
                ? Number(floor.gridMetersPerCell)
                : 1;
            return Math.hypot(
                dimension.end.x - dimension.start.x,
                dimension.end.y - dimension.start.y
            ) / GRID_SIZE * metersPerCell;
        }

        function isMarqueeSelected(type, value) {
            return marqueeSelected.some(item => item.type === type && item.value === value);
        }

        function getRoomBounds(room) {
            return room.points.reduce((bounds, point) => ({
                minX: Math.min(bounds.minX, point.x),
                minY: Math.min(bounds.minY, point.y),
                maxX: Math.max(bounds.maxX, point.x),
                maxY: Math.max(bounds.maxY, point.y)
            }), {
                minX: Infinity,
                minY: Infinity,
                maxX: -Infinity,
                maxY: -Infinity
            });
        }

        function getNodeDisplayName(node) {
            const iconNames = {
                'fa-server': 'Router',
                'fa-plug': 'Outlet',
                'fa-network-wired': 'Switch Hub',
                'fa-sliders': 'Switch Manage',
                'fa-diagram-project': 'Switch Layer3',
                'fa-ethernet': 'Switch PoS',
                'fa-right-left': 'Media Converter',
                'fa-shield-halved': 'Firewall',
                'fa-database': 'Server',
                'fa-desktop': 'Workstation',
                'fa-laptop': 'Notebook',
                'fa-wifi': 'Access Point'
            };
            const typeName = node.type === 'Switch' ? 'Switch Hub' : node.type;
            const names = [
                node.asset && node.asset.name,
                node.name,
                node.label,
                typeName,
                iconNames[node.icon]
            ];
            const name = names.find(value => typeof value === 'string' && value.trim());
            return name ? name.trim() : 'อุปกรณ์';
        }

        function getConnectionSummary(connection, source, target) {
            const sourcePort = typeof connection.fromPort === 'string'
                ? connection.fromPort.trim()
                : '';
            const targetPort = typeof connection.toPort === 'string'
                ? connection.toPort.trim()
                : '';
            const vlan = typeof connection.vlan === 'string'
                ? connection.vlan.trim()
                : '';
            const sourceName = getNodeDisplayName(source) + (sourcePort ? ' ' + sourcePort : '');
            const targetName = getNodeDisplayName(target) + (targetPort ? ' ' + targetPort : '');
            const details = [
                sourceName + ' ↔ ' + targetName,
                connection.type === 'fiber' ? 'Fiber Optic' : 'RJ45'
            ];
            if (vlan) details.push('VLAN ' + vlan);
            return details.join(' · ');
        }

        function calculateCableLength(connection) {
            const source = nodes.find(node => node.id === connection.from);
            const target = nodes.find(node => node.id === connection.to);
            if (!source || !target) return 0;
            const geometry = getConnectionGeometry(
                connection,
                source,
                target,
                getOccupiedCableObstacles(connection)
            );
            const points = geometry.points || [];
            let lengthPixels = 0;
            for (let index = 1; index < points.length; index++) {
                lengthPixels += Math.hypot(
                    points[index].x - points[index - 1].x,
                    points[index].y - points[index - 1].y
                );
            }
            const floor = getCurrentFloor();
            const metersPerCell = floor && floor.gridMetersPerCell
                ? Number(floor.gridMetersPerCell)
                : 1;
            return lengthPixels / GRID_SIZE * metersPerCell;
        }

        function addConnectionCableLabels(connection, geometry) {
            const points = geometry.points || [];
            if (points.length < 2) return;

            const labels = [];
            const fromPort = typeof connection.fromPort === 'string' ? connection.fromPort.trim() : '';
            const toPort = typeof connection.toPort === 'string' ? connection.toPort.trim() : '';
            const vlan = typeof connection.vlan === 'string' ? connection.vlan.trim() : '';
            if (fromPort) labels.push({
                text: fromPort,
                point: points[1] || points[0],
                side: 'source'
            });
            if (toPort) labels.push({
                text: toPort,
                point: points[points.length - 2] || points[points.length - 1],
                side: 'target'
            });
            if (vlan) labels.push({
                text: 'VLAN ' + vlan,
                point: points[Math.floor(points.length / 2)],
                side: 'middle'
            });
            labels.forEach((label, index) => {
                if (!label.text) return;
                const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                const labelText = label.text.length > 18
                    ? label.text.slice(0, 17) + '...'
                    : label.text;
                text.textContent = labelText;
                text.setAttribute('x', label.point.x);
                text.setAttribute('y', label.point.y - (label.side === 'middle' ? 10 : 8) - (index % 2) * 2);
                text.setAttribute('class', 'cable-label');
                text.setAttribute('text-anchor', 'middle');
                svgLayer.appendChild(text);
            });
        }

        function getDeviceImagePath(type) {
            const imagePaths = {
                'Outlet': 'รูปอุปกรณ์/Outlet.png',
                'Switch': 'รูปอุปกรณ์/network-hup.png',
                'Switch Hub': 'รูปอุปกรณ์/network-hup.png',
                'Switch Manage': 'รูปอุปกรณ์/Switch manage.png',
                'Switch Layer3': 'รูปอุปกรณ์/อุปกรณ์ Switch Layer3.png',
                'Switch PoS': 'รูปอุปกรณ์/switch PoS.png',
                'Media Converter': 'รูปอุปกรณ์/Media-Converter.png',
                'Workstation': 'รูปอุปกรณ์/คอม.png',
                'Notebook': 'รูปอุปกรณ์/noetbook.png'
            };
            return imagePaths[type] || '';
        }

        function getNodeCenter(node) {
            const width = node.width || (node.type === 'Door' ? 120 : NODE_WIDTH);
            const height = node.height || (node.type === 'Door' ? 80 : NODE_HEIGHT);
            return {
                x: node.x + width / 2,
                y: node.y + height / 2
            };
        }

        function getNodeVisualBounds(node) {
            const center = getNodeCenter(node);
            if (node.type === 'Door') {
                const radians = (node.rotation || 0) * Math.PI / 180;
                const extent = 45 * (Math.abs(Math.cos(radians)) + Math.abs(Math.sin(radians)));
                return {
                    left: center.x - extent,
                    top: center.y - extent,
                    right: center.x + extent,
                    bottom: center.y + extent
                };
            }
            return {
                left: center.x - NODE_WIDTH / 2,
                top: center.y - NODE_HEIGHT / 2,
                right: center.x + NODE_WIDTH / 2,
                bottom: center.y + NODE_HEIGHT / 2
            };
        }

        function getNodeCableObstacle(node) {
            const bounds = getNodeVisualBounds(node);
            return {
                left: bounds.left - 12,
                top: bounds.top - 4,
                right: bounds.right + 12,
                bottom: bounds.bottom + 4
            };
        }

        function getBottomConnectionRoutePoint(source, target) {
            const sourceCenter = getNodeCenter(source);
            const targetCenter = getNodeCenter(target);
            const point = {
                x: (sourceCenter.x + targetCenter.x) / 2,
                y: Math.max(
                    getNodeCableObstacle(source).bottom,
                    getNodeCableObstacle(target).bottom
                ) + 20
            };
            const obstacles = nodes.map(getNodeCableObstacle);
            let intersectingObstacles = obstacles.filter(obstacle =>
                point.x >= obstacle.left && point.x <= obstacle.right &&
                point.y >= obstacle.top && point.y <= obstacle.bottom
            );
            while (intersectingObstacles.length) {
                point.y = Math.max(...intersectingObstacles.map(obstacle => obstacle.bottom)) + 20;
                intersectingObstacles = obstacles.filter(obstacle =>
                    point.x >= obstacle.left && point.x <= obstacle.right &&
                    point.y >= obstacle.top && point.y <= obstacle.bottom
                );
            }
            return point;
        }

        function getConnectionOutsidePoint(node, side, port, gap) {
            const obstacle = getNodeCableObstacle(node);
            if (side === 'left') {
                return { x: Math.min(port.x, obstacle.left - gap), y: port.y };
            }
            if (side === 'right') {
                return { x: Math.max(port.x, obstacle.right + gap), y: port.y };
            }
            if (side === 'top') {
                return { x: port.x, y: Math.min(port.y, obstacle.top - gap) };
            }
            return { x: port.x, y: Math.max(port.y, obstacle.bottom + gap) };
        }

        function getConnectionRoutePoints(connection, start, end) {
            if (Array.isArray(connection.routePoints)) {
                return connection.routePoints.filter(point =>
                    point && Number.isFinite(point.x) && Number.isFinite(point.y)
                );
            }
            const offset = connection.routeOffset || { x: 0, y: 0 };
            return [{
                x: (start.x + end.x) / 2 + offset.x,
                y: (start.y + end.y) / 2 + offset.y
            }];
        }

        function getConnectionColorClass(connection, source, target) {
            if (connection.type === 'fiber') return 'cable-fiber';

            const types = [source.type, target.type].map(type =>
                String(type || '').trim().toLowerCase()
            );
            const isManagementSwitch = type =>
                type === 'switch manage' || type === 'switch management' || type === 'managed switch';
            const isLayer3Switch = type =>
                type === 'switch layer3' || type === 'switch layer 3' || type === 'layer 3 switch';
            const isSwitch = type => type === 'switch' || type.indexOf('switch ') === 0;
            const isClient = type =>
                type === 'workstation' || type === 'notebook' || type === 'computer' || type === 'client' ||
                type === 'computer / client' || type === 'pc / client';

            if (types.some(isManagementSwitch)) return 'cable-rj45 cable-rj45-management';
            const layer3Uplink = (isLayer3Switch(types[0]) && isSwitch(types[1])) ||
                (isLayer3Switch(types[1]) && isSwitch(types[0]));
            if (layer3Uplink) {
                return 'cable-rj45 cable-rj45-layer3';
            }
            if (types.every(isSwitch)) return 'cable-rj45 cable-rj45-uplink';
            if (types.some(isClient) && types.some(isSwitch)) {
                return 'cable-rj45 cable-rj45-client-switch';
            }
            return 'cable-rj45 cable-rj45-default';
        }

        function getConnectionBranchAnchorId(source, target) {
            const isSwitch = node => {
                const type = String(node.type || '').trim().toLowerCase();
                return type === 'switch' || type.indexOf('switch ') === 0 ||
                    type === 'layer 3 switch';
            };
            return isSwitch(target) && !isSwitch(source) ? target.id : source.id;
        }

        function getConnectionPort(bounds, center, side, offset, gap) {
            const boundsWidth = bounds.right - bounds.left;
            const boundsHeight = bounds.bottom - bounds.top;
            const iconWidth = Math.min(NODE_ICON_SIZE, boundsWidth);
            const iconHeight = Math.min(NODE_ICON_SIZE, boundsHeight);
            if (side === 'left') {
                const edge = { x: bounds.left, y: center.y + offset };
                return {
                    point: {
                        x: edge.x + (boundsWidth - iconWidth) / 2 + NODE_ICON_OVERLAP,
                        y: edge.y
                    },
                    routingPoint: edge,
                    outside: { x: edge.x - gap, y: edge.y }
                };
            }
            if (side === 'right') {
                const edge = { x: bounds.right, y: center.y + offset };
                return {
                    point: {
                        x: edge.x - (boundsWidth - iconWidth) / 2 - NODE_ICON_OVERLAP,
                        y: edge.y
                    },
                    routingPoint: edge,
                    outside: { x: edge.x + gap, y: edge.y }
                };
            }
            if (side === 'top') {
                const edge = { x: center.x + offset, y: bounds.top };
                return {
                    point: {
                        x: edge.x,
                        y: edge.y + boundsHeight / 2 - iconHeight / 2 +
                            NODE_ICON_VERTICAL_OFFSET + NODE_ICON_OVERLAP
                    },
                    routingPoint: edge,
                    outside: { x: edge.x, y: edge.y - gap }
                };
            }
            const edge = { x: center.x + offset, y: bounds.bottom };
            return {
                point: {
                    x: edge.x,
                    y: edge.y - boundsHeight / 2 + iconHeight / 2 +
                        NODE_ICON_VERTICAL_OFFSET - NODE_ICON_OVERLAP
                },
                routingPoint: edge,
                outside: { x: edge.x, y: edge.y + gap }
            };
        }

        function getConnectionPointAtDistance(points, requestedDistance, fromEnd) {
            const segments = [];
            let totalLength = 0;
            for (let index = 1; index < points.length; index++) {
                const first = points[index - 1];
                const second = points[index];
                const length = Math.hypot(second.x - first.x, second.y - first.y);
                segments.push({ first: first, second: second, length: length });
                totalLength += length;
            }

            let remaining = Math.min(requestedDistance, totalLength / 2);
            const orderedSegments = fromEnd ? segments.slice().reverse() : segments;
            for (const segment of orderedSegments) {
                if (segment.length >= remaining && segment.length > 0) {
                    const ratio = remaining / segment.length;
                    return fromEnd
                        ? {
                            x: segment.second.x + (segment.first.x - segment.second.x) * ratio,
                            y: segment.second.y + (segment.first.y - segment.second.y) * ratio
                        }
                        : {
                            x: segment.first.x + (segment.second.x - segment.first.x) * ratio,
                            y: segment.first.y + (segment.second.y - segment.first.y) * ratio
                        };
                }
                remaining -= segment.length;
            }
            return points[Math.floor((points.length - 1) / 2)];
        }

        function getConnectionBranchRoutePoint(geometry, anchorSide) {
            return getConnectionPointAtDistance(
                geometry.routingPoints || geometry.points,
                48,
                anchorSide === 'to'
            );
        }

        function getConnectionLaneOffset(connection, nodeId, span) {
            const incidentConnections = connections.filter(item =>
                item.from === nodeId || item.to === nodeId
            );
            const laneKeys = [];
            incidentConnections.forEach(item => {
                const key = item.busId ? 'bus:' + item.busId : item;
                if (!laneKeys.includes(key)) laneKeys.push(key);
            });
            const connectionKey = connection.busId ? 'bus:' + connection.busId : connection;
            const laneIndex = laneKeys.indexOf(connectionKey);
            if (laneIndex < 0 || laneKeys.length < 2) return 0;
            const spacing = Math.min(8, (span - 16) / (laneKeys.length - 1));
            return (laneIndex - (laneKeys.length - 1) / 2) * spacing;
        }

        function getConnectionObstacles(points) {
            const clearance = 5;
            return points.slice(1).map((point, index) => {
                const previous = points[index];
                return {
                    left: Math.min(previous.x, point.x) - clearance,
                    top: Math.min(previous.y, point.y) - clearance,
                    right: Math.max(previous.x, point.x) + clearance,
                    bottom: Math.max(previous.y, point.y) + clearance
                };
            });
        }

        function getOccupiedCableObstacles(connection) {
            const trunkGroup = renderedConnectionTrunkGroups.get(connection);
            return Array.from(renderedConnectionPaths.entries())
                .filter(([item]) => {
                    if (item === connection) return false;
                    if (trunkGroup &&
                        (item === trunkGroup ||
                            renderedConnectionTrunkGroups.get(item) === trunkGroup)) return false;
                    return !connection.busId || item.busId !== connection.busId;
                })
                .reduce((all, entry) => all.concat(entry[1]), []);
        }

        function getConnectionGeometry(connection, source, target, occupiedCableObstacles) {
            const sourceCenter = getNodeCenter(source);
            const targetCenter = getNodeCenter(target);
            const deltaX = targetCenter.x - sourceCenter.x;
            const deltaY = targetCenter.y - sourceCenter.y;
            const horizontal = Math.abs(deltaX) >= Math.abs(deltaY);
            const sourceBounds = getNodeVisualBounds(source);
            const targetBounds = getNodeVisualBounds(target);
            const gap = 6;
            let sourceSide = horizontal
                ? (deltaX >= 0 ? 'right' : 'left')
                : (deltaY >= 0 ? 'bottom' : 'top');
            let targetSide = horizontal
                ? (deltaX >= 0 ? 'left' : 'right')
                : (deltaY >= 0 ? 'top' : 'bottom');
            if (connection.busAnchorId === source.id && connection.busAnchorPortSide) {
                sourceSide = connection.busAnchorPortSide;
            }
            if (connection.busAnchorId === target.id && connection.busAnchorPortSide) {
                targetSide = connection.busAnchorPortSide;
            }
            if (isConnectionSide(connection.fromSide) && connection.fromSide !== 'auto') {
                sourceSide = connection.fromSide;
            }
            if (isConnectionSide(connection.toSide) && connection.toSide !== 'auto') {
                targetSide = connection.toSide;
            }
            const sourceOffset = getConnectionLaneOffset(
                connection,
                source.id,
                sourceSide === 'left' || sourceSide === 'right'
                    ? sourceBounds.bottom - sourceBounds.top
                    : sourceBounds.right - sourceBounds.left
            );
            const targetOffset = getConnectionLaneOffset(
                connection,
                target.id,
                targetSide === 'left' || targetSide === 'right'
                    ? targetBounds.bottom - targetBounds.top
                    : targetBounds.right - targetBounds.left
            );
            const sourcePort = getConnectionPort(
                sourceBounds,
                sourceCenter,
                sourceSide,
                sourceOffset,
                gap
            );
            const targetPort = getConnectionPort(
                targetBounds,
                targetCenter,
                targetSide,
                targetOffset,
                gap
            );
            const start = {
                x: Math.round(sourcePort.point.x),
                y: Math.round(sourcePort.point.y)
            };
            const end = {
                x: Math.round(targetPort.point.x),
                y: Math.round(targetPort.point.y)
            };
            const startOutside = getConnectionOutsidePoint(
                source,
                sourceSide,
                sourcePort.outside,
                gap
            );
            const endOutside = getConnectionOutsidePoint(
                target,
                targetSide,
                targetPort.outside,
                gap
            );
            startOutside.x = Math.round(startOutside.x);
            startOutside.y = Math.round(startOutside.y);
            endOutside.x = Math.round(endOutside.x);
            endOutside.y = Math.round(endOutside.y);
            if (sourceSide === 'top' || sourceSide === 'bottom') {
                startOutside.x = start.x;
            } else {
                startOutside.y = start.y;
            }
            if (targetSide === 'top' || targetSide === 'bottom') {
                endOutside.x = end.x;
            } else {
                endOutside.y = end.y;
            }
            const alignmentThreshold = 8;
            const usesVerticalPorts =
                (sourceSide === 'top' || sourceSide === 'bottom') &&
                (targetSide === 'top' || targetSide === 'bottom');
            const usesHorizontalPorts =
                (sourceSide === 'left' || sourceSide === 'right') &&
                (targetSide === 'left' || targetSide === 'right');
            if (usesVerticalPorts && Math.abs(start.x - end.x) <= alignmentThreshold) {
                const alignedX = Math.round((start.x + end.x) / 2);
                start.x = alignedX;
                startOutside.x = alignedX;
                end.x = alignedX;
                endOutside.x = alignedX;
            } else if (usesHorizontalPorts &&
                Math.abs(start.y - end.y) <= alignmentThreshold) {
                const alignedY = Math.round((start.y + end.y) / 2);
                start.y = alignedY;
                startOutside.y = alignedY;
                end.y = alignedY;
                endOutside.y = alignedY;
            }

            const hasRequestedRoutes = Array.isArray(connection.routePoints) &&
                connection.routePoints.length > 0;
            const usesExplicitBottomRouting =
                connection.fromSide === 'bottom' && connection.toSide === 'bottom';
            const requestedRoutes = hasRequestedRoutes
                ? getConnectionRoutePoints(connection, sourceCenter, targetCenter)
                : usesExplicitBottomRouting
                    ? [getBottomConnectionRoutePoint(source, target)]
                    : [{
                        x: (startOutside.x + endOutside.x) / 2,
                        y: (startOutside.y + endOutside.y) / 2
                    }];
            const nodeObstacles = nodes.map(getNodeCableObstacle);
            const obstacles = nodeObstacles.slice();
            obstacles.push(...(occupiedCableObstacles || []));
            const points = [start, startOutside];
            const routes = [];
            let current = startOutside;

            requestedRoutes.forEach(requestedRoute => {
                const graph = createConnectionRouteGraph(
                    current,
                    endOutside,
                    requestedRoute,
                    obstacles,
                    nodeObstacles
                );
                const route = findNearestRoutePoint(graph, requestedRoute);
                points.push(...findOrthogonalPath(graph, current, route).slice(1));
                routes.push(route);
                current = route;
            });

            const routeHint = {
                x: (current.x + endOutside.x) / 2,
                y: (current.y + endOutside.y) / 2
            };
            const finalGraph = createConnectionRouteGraph(
                current,
                endOutside,
                routeHint,
                obstacles,
                nodeObstacles
            );
            points.push(...findOrthogonalPath(finalGraph, current, endOutside).slice(1), end);

            const displayPoints = simplifyConnectionPoints(points);
            const routingPoints = displayPoints.map(point => ({ x: point.x, y: point.y }));
            routingPoints[0] = sourcePort.routingPoint;
            routingPoints[routingPoints.length - 1] = targetPort.routingPoint;

            return {
                points: displayPoints,
                routingPoints: simplifyConnectionPoints(routingPoints),
                routes: routes,
                start: start,
                startOutside: startOutside,
                end: end,
                endOutside: endOutside,
                sourcePortSide: sourceSide,
                targetPortSide: targetSide
            };
        }

        function buildConnectionTrunkGroups() {
            const connectionsByTarget = new Map();
            connections.forEach(connection => {
                if (!connection.to || connection.independent === true ||
                    !nodes.some(node => node.id === connection.from) ||
                    !nodes.some(node => node.id === connection.to)) return;
                if (!connectionsByTarget.has(connection.to)) {
                    connectionsByTarget.set(connection.to, []);
                }
                connectionsByTarget.get(connection.to).push(connection);
            });

            const groupsByConnection = new Map();
            connectionsByTarget.forEach((members, targetId) => {
                if (members.length < 2) return;
                const group = {
                    targetId,
                    members,
                    endpointGeometries: new Map(),
                    branchGeometries: new Map(),
                    branchElements: new Map(),
                    junctionElements: [],
                    routeHandles: []
                };
                members.forEach(connection => groupsByConnection.set(connection, group));
            });
            return groupsByConnection;
        }

        function getConnectionTrunkGroupGeometry(group, occupiedCableObstacles) {
            const target = nodes.find(node => node.id === group.targetId);
            if (!target) return null;

            let sourceOutsideX = 0;
            let sourceOutsideY = 0;
            let endpointCount = 0;
            group.endpointGeometries.clear();
            group.members.forEach(connection => {
                const source = nodes.find(node => node.id === connection.from);
                if (!source) return;
                const endpointGeometry = getConnectionGeometry(
                    connection,
                    source,
                    target,
                    []
                );
                group.endpointGeometries.set(connection, endpointGeometry);
                sourceOutsideX += endpointGeometry.startOutside.x;
                sourceOutsideY += endpointGeometry.startOutside.y;
                endpointCount++;
            });
            if (!endpointCount) return null;

            const trunkStart = {
                x: Math.round(sourceOutsideX / endpointCount),
                y: Math.round(sourceOutsideY / endpointCount)
            };
            const targetCenter = getNodeCenter(target);
            const deltaX = targetCenter.x - trunkStart.x;
            const deltaY = targetCenter.y - trunkStart.y;
            const horizontal = Math.abs(deltaX) >= Math.abs(deltaY);
            const targetSideHints = group.members.map(connection => {
                if (connection.busAnchorId === target.id &&
                    isConnectionSide(connection.busAnchorPortSide)) {
                    return connection.busAnchorPortSide;
                }
                return isConnectionSide(connection.toSide) && connection.toSide !== 'auto'
                    ? connection.toSide
                    : null;
            }).filter(Boolean);
            const uniqueTargetSideHints = Array.from(new Set(targetSideHints));
            const targetSide = uniqueTargetSideHints.length === 1
                ? uniqueTargetSideHints[0]
                : horizontal
                    ? (deltaX >= 0 ? 'left' : 'right')
                    : (deltaY >= 0 ? 'top' : 'bottom');
            const gap = 6;
            const targetBounds = getNodeVisualBounds(target);
            const targetPort = getConnectionPort(
                targetBounds,
                targetCenter,
                targetSide,
                0,
                gap
            );
            const end = {
                x: Math.round(targetPort.point.x),
                y: Math.round(targetPort.point.y)
            };
            const endOutside = getConnectionOutsidePoint(
                target,
                targetSide,
                targetPort.outside,
                gap
            );
            endOutside.x = Math.round(endOutside.x);
            endOutside.y = Math.round(endOutside.y);
            if (targetSide === 'top' || targetSide === 'bottom') {
                endOutside.x = end.x;
            } else {
                endOutside.y = end.y;
            }

            const routeConnection = group.members.find(connection =>
                Array.isArray(connection.routePoints) && connection.routePoints.length
            );
            const usesExplicitBottomRouting = group.members.every(connection =>
                connection.fromSide === 'bottom' && connection.toSide === 'bottom'
            );
            let requestedRoutes;
            if (routeConnection) {
                requestedRoutes = getConnectionRoutePoints(
                    routeConnection,
                    trunkStart,
                    targetCenter
                );
            } else if (usesExplicitBottomRouting) {
                const firstSource = nodes.find(node => node.id === group.members[0].from);
                requestedRoutes = firstSource
                    ? [getBottomConnectionRoutePoint(firstSource, target)]
                    : [];
            } else {
                requestedRoutes = [{
                    x: (trunkStart.x + endOutside.x) / 2,
                    y: (trunkStart.y + endOutside.y) / 2
                }];
            }

            const nodeObstacles = nodes.map(getNodeCableObstacle);
            const obstacles = nodeObstacles.concat(occupiedCableObstacles || []);
            const points = [trunkStart];
            const routes = [];
            let current = trunkStart;
            requestedRoutes.forEach(requestedRoute => {
                const graph = createConnectionRouteGraph(
                    current,
                    endOutside,
                    requestedRoute,
                    obstacles,
                    nodeObstacles
                );
                const route = findNearestRoutePoint(graph, requestedRoute);
                points.push(...findOrthogonalPath(graph, current, route).slice(1));
                routes.push(route);
                current = route;
            });

            const routeHint = {
                x: (current.x + endOutside.x) / 2,
                y: (current.y + endOutside.y) / 2
            };
            const finalGraph = createConnectionRouteGraph(
                current,
                endOutside,
                routeHint,
                obstacles,
                nodeObstacles
            );
            points.push(...findOrthogonalPath(finalGraph, current, endOutside).slice(1), end);
            const displayPoints = simplifyConnectionPoints(points);
            const routingPoints = displayPoints.map(point => ({ x: point.x, y: point.y }));
            routingPoints[routingPoints.length - 1] = targetPort.routingPoint;

            return {
                points: displayPoints,
                routingPoints: simplifyConnectionPoints(routingPoints),
                routes,
                targetPortSide: targetSide
            };
        }

        function getConnectionSegmentAtDistance(points, requestedDistance) {
            let distanceAlong = 0;
            for (let index = 1; index < points.length; index++) {
                const start = points[index - 1];
                const end = points[index];
                const length = Math.hypot(end.x - start.x, end.y - start.y);
                if (requestedDistance <= distanceAlong + length || index === points.length - 1) {
                    return { start, end };
                }
                distanceAlong += length;
            }
            return points.length > 1
                ? { start: points[0], end: points[1] }
                : null;
        }

        function getConnectionTrunkBranchGeometry(group, connection) {
            const endpointGeometry = group.endpointGeometries.get(connection);
            if (!endpointGeometry || !group.geometry) return null;
            const projection = projectPointOntoConnection(
                group.geometry.points,
                endpointGeometry.startOutside
            );
            const segment = getConnectionSegmentAtDistance(
                group.geometry.points,
                projection.distanceAlong
            );
            const junction = projection.point;
            const isVerticalTrunk = segment && segment.start.x === segment.end.x;
            const elbow = isVerticalTrunk
                ? { x: junction.x, y: endpointGeometry.startOutside.y }
                : { x: endpointGeometry.startOutside.x, y: junction.y };
            const points = [endpointGeometry.start, endpointGeometry.startOutside];
            if (elbow.x !== endpointGeometry.startOutside.x ||
                elbow.y !== endpointGeometry.startOutside.y) points.push(elbow);
            points.push(junction);
            const displayPoints = simplifyConnectionPoints(points);
            return {
                points: displayPoints,
                routingPoints: displayPoints.map(point => ({ x: point.x, y: point.y })),
                routes: [],
                sourcePortSide: endpointGeometry.sourcePortSide,
                targetPortSide: group.geometry.targetPortSide,
                junction
            };
        }

        function prepareConnectionTrunkGroups() {
            const groups = Array.from(new Set(renderedConnectionTrunkGroups.values()));
            groups.forEach(group => {
                group.geometry = getConnectionTrunkGroupGeometry(
                    group,
                    getOccupiedCableObstacles(group.members[0])
                );
                if (!group.geometry) {
                    group.members.forEach(connection =>
                        renderedConnectionTrunkGroups.delete(connection)
                    );
                    return;
                }
                group.branchGeometries.clear();
                group.members.forEach(connection => {
                    const geometry = getConnectionTrunkBranchGeometry(group, connection);
                    if (!geometry) return;
                    group.branchGeometries.set(connection, geometry);
                    renderedConnectionPaths.set(
                        connection,
                        getConnectionObstacles(geometry.routingPoints || geometry.points)
                    );
                });
                renderedConnectionPaths.set(
                    group,
                    getConnectionObstacles(group.geometry.routingPoints || group.geometry.points)
                );
            });
        }

        function isConnectionTrunkGroupSelected(group) {
            return selectedNodeId === group.targetId ||
                selectedTrunkTargetId === group.targetId;
        }

        function selectConnectionTrunkGroup(event, group) {
            event.preventDefault();
            event.stopPropagation();
            if (event.shiftKey && !isRoomMode && !isRoomEraseMode) {
                addConnectionRoutePoint(group.members[0], group.geometry, event);
                return;
            }
            selectedTrunkTargetId = group.targetId;
            selectedNodeId = null;
            selectedRoom = null;
            selectedAnnotation = null;
            selectedDimension = null;
            selectedWall = null;
            renderAll();
        }

        function renderConnectionTrunkRouteHandles(group) {
            if (group.routeHandles.length || isRoomMode || isRoomEraseMode) return;
            const connection = group.members[0];
            const connectionIndex = connections.indexOf(connection);
            const handles = group.geometry.routes.map((route, routeIndex) => {
                const handle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                handle.setAttribute('cx', route.x);
                handle.setAttribute('cy', route.y);
                handle.setAttribute('r', 6);
                handle.setAttribute('class', 'connection-route-handle');
                handle.dataset.connectionIndex = String(connectionIndex);
                handle.dataset.routeIndex = String(routeIndex);
                handle.setAttribute(
                    'aria-label',
                    'ลากเพื่อปรับแนวสายรวม; คลิกขวาเพื่อลบจุดหัก; ดับเบิลคลิกเพื่อจัดสายอัตโนมัติ'
                );
                handle.setAttribute(
                    'title',
                    'ลากเพื่อปรับแนวสายรวม; คลิกขวาเพื่อลบจุดหัก; ดับเบิลคลิกเพื่อจัดสายอัตโนมัติ'
                );
                handle.onmousedown = event => {
                    if (event.detail >= 2) {
                        resetConnectionRoute(event, connection);
                        return;
                    }
                    startConnectionRouteEdit(
                        event,
                        connection,
                        group.trunkLine,
                        handles,
                        routeIndex,
                        group.geometry
                    );
                };
                handle.oncontextmenu = event =>
                    removeConnectionRoutePoint(event, connection, routeIndex, group.geometry);
                handle.onclick = event => event.stopPropagation();
                return handle;
            });
            group.routeHandles = handles;
            handles.forEach(handle => svgLayer.appendChild(handle));
        }

        function renderConnectionTrunkGroup(group) {
            if (!group.geometry) return;
            const target = nodes.find(node => node.id === group.targetId);
            const firstConnection = group.members[0];
            const source = nodes.find(node => node.id === firstConnection.from);
            if (!target || !source) return;

            group.branchElements = new Map(
                group.members.map(connection => [
                    connection,
                    svgLayer.querySelector(
                        '.connection-branch[data-connection-index="' +
                        connections.indexOf(connection) + '"]'
                    )
                ])
            );
            group.junctionElements = [];
            group.routeHandles = [];

            const trunk = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            trunk.setAttribute('d', getConnectionPath(group.geometry.points));
            trunk.setAttribute(
                'class',
                'connection-line connection-trunk ' +
                getConnectionColorClass(firstConnection, source, target) +
                (isConnectionTrunkGroupSelected(group) ? ' connection-trunk-selected' : '')
            );
            trunk.dataset.trunkTargetId = String(group.targetId);
            trunk.setAttribute('aria-label', 'มัดรวมสาย ' + group.members.length + ' เส้น');
            trunk.setAttribute('title', 'มัดรวมสาย ' + group.members.length + ' เส้น');
            trunk.onmousedown = event => event.stopPropagation();
            trunk.onclick = event => selectConnectionTrunkGroup(event, group);
            group.trunkLine = trunk;
            svgLayer.appendChild(trunk);

            const seenJunctions = new Set();
            group.members.forEach(connection => {
                const branch = group.branchGeometries.get(connection);
                if (!branch) return;
                const key = branch.junction.x + ',' + branch.junction.y;
                if (seenJunctions.has(key)) return;
                seenJunctions.add(key);
                const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                dot.setAttribute('cx', branch.junction.x);
                dot.setAttribute('cy', branch.junction.y);
                dot.setAttribute('r', 3.5);
                dot.setAttribute('class', 'connection-junction-dot');
                dot.setAttribute('aria-hidden', 'true');
                group.junctionElements.push(dot);
                svgLayer.appendChild(dot);
            });

            const badgePoint = getConnectionPointAtDistance(
                group.geometry.points,
                Number.MAX_SAFE_INTEGER,
                false
            );
            const badge = document.createElementNS('http://www.w3.org/2000/svg', 'text');
            badge.setAttribute('x', badgePoint.x);
            badge.setAttribute('y', badgePoint.y - 8);
            badge.setAttribute('class', 'connection-trunk-badge');
            if (isConnectionTrunkGroupSelected(group)) {
                badge.classList.add('connection-trunk-selected');
            }
            badge.setAttribute('text-anchor', 'middle');
            badge.textContent = 'x' + group.members.length;
            badge.setAttribute('aria-label', group.members.length + ' สายในมัดรวม');
            badge.onmousedown = event => event.stopPropagation();
            badge.onclick = event => selectConnectionTrunkGroup(event, group);
            group.badge = badge;
            svgLayer.appendChild(badge);

            if (isConnectionTrunkGroupSelected(group)) {
                renderConnectionTrunkRouteHandles(group);
            }
        }

        function updateConnectionTrunkGroup(group, handles) {
            const geometry = getConnectionTrunkGroupGeometry(
                group,
                getOccupiedCableObstacles(group.members[0])
            );
            if (!geometry) return;
            group.geometry = geometry;
            group.branchGeometries.clear();
            group.members.forEach(connection => {
                const branch = getConnectionTrunkBranchGeometry(group, connection);
                if (!branch) return;
                group.branchGeometries.set(connection, branch);
                const branchElement = group.branchElements.get(connection);
                if (branchElement) {
                    branchElement.setAttribute('d', getConnectionPath(branch.points));
                }
                renderedConnectionPaths.set(
                    connection,
                    getConnectionObstacles(branch.routingPoints || branch.points)
                );
            });
            if (group.trunkLine) {
                group.trunkLine.setAttribute('d', getConnectionPath(geometry.points));
            }
            group.junctionElements.forEach(element => element.remove());
            group.junctionElements = [];
            const seenJunctions = new Set();
            group.members.forEach(connection => {
                const branch = group.branchGeometries.get(connection);
                if (!branch) return;
                const key = branch.junction.x + ',' + branch.junction.y;
                if (seenJunctions.has(key)) return;
                seenJunctions.add(key);
                const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                dot.setAttribute('cx', branch.junction.x);
                dot.setAttribute('cy', branch.junction.y);
                dot.setAttribute('r', 3.5);
                dot.setAttribute('class', 'connection-junction-dot');
                dot.setAttribute('aria-hidden', 'true');
                group.junctionElements.push(dot);
                svgLayer.appendChild(dot);
            });
            const badgePoint = getConnectionPointAtDistance(
                geometry.points,
                Number.MAX_SAFE_INTEGER,
                false
            );
            if (group.badge) {
                group.badge.setAttribute('x', badgePoint.x);
                group.badge.setAttribute('y', badgePoint.y - 8);
            }
            renderedConnectionPaths.set(
                group,
                getConnectionObstacles(geometry.routingPoints || geometry.points)
            );
            geometry.routes.forEach((route, index) => {
                if (!handles[index]) return;
                handles[index].setAttribute('cx', route.x);
                handles[index].setAttribute('cy', route.y);
            });
        }

        function updateConnectionTrunkSelection() {
            const groups = Array.from(new Set(renderedConnectionTrunkGroups.values()));
            groups.forEach(group => {
                const selected = isConnectionTrunkGroupSelected(group);
                if (group.trunkLine) {
                    group.trunkLine.classList.toggle('connection-trunk-selected', selected);
                }
                group.branchElements.forEach(element => {
                    if (element) {
                        element.classList.toggle('connection-trunk-selected', selected);
                    }
                });
                if (group.badge) {
                    group.badge.classList.toggle('connection-trunk-selected', selected);
                }
                if (selected) {
                    renderConnectionTrunkRouteHandles(group);
                } else {
                    group.routeHandles.forEach(handle => handle.remove());
                    group.routeHandles = [];
                }
            });
        }

        function createConnectionRouteGraph(start, end, route, obstacles, fallbackObstacles) {
            const xCoordinates = [start.x, end.x, route.x];
            const yCoordinates = [start.y, end.y, route.y];
            obstacles.forEach(obstacle => {
                xCoordinates.push(obstacle.left, obstacle.right);
                yCoordinates.push(obstacle.top, obstacle.bottom);
            });
            const routingMargin = 24;
            const minX = xCoordinates.reduce((min, value) => Math.min(min, value), Infinity);
            const maxX = xCoordinates.reduce((max, value) => Math.max(max, value), -Infinity);
            const minY = yCoordinates.reduce((min, value) => Math.min(min, value), Infinity);
            const maxY = yCoordinates.reduce((max, value) => Math.max(max, value), -Infinity);
            xCoordinates.push(
                minX - routingMargin,
                maxX + routingMargin
            );
            yCoordinates.push(
                minY - routingMargin,
                maxY + routingMargin
            );

            const uniqueSorted = values => Array.from(new Set(values)).sort((first, second) => first - second);
            const xs = uniqueSorted(xCoordinates);
            const ys = uniqueSorted(yCoordinates);
            const points = new Map();
            const edges = new Map();

            xs.forEach(x => ys.forEach(y => {
                const point = { x: x, y: y };
                if (!obstacles.some(obstacle => isInsideObstacle(point, obstacle))) {
                    const key = pointKey(point);
                    points.set(key, point);
                    edges.set(key, []);
                }
            }));

            const connectAdjacent = groups => {
                groups.forEach(group => {
                    group.sort((first, second) => first.x === second.x
                        ? first.y - second.y
                        : first.x - second.x);
                    for (let index = 0; index < group.length - 1; index++) {
                        const first = group[index];
                        const second = group[index + 1];
                        if (!isConnectionSegmentClear(first, second, obstacles)) continue;
                        const firstKey = pointKey(first);
                        const secondKey = pointKey(second);
                        const distance = Math.abs(second.x - first.x) + Math.abs(second.y - first.y);
                        const direction = first.x === second.x ? 'vertical' : 'horizontal';
                        edges.get(firstKey).push({ key: secondKey, distance: distance, direction: direction });
                        edges.get(secondKey).push({ key: firstKey, distance: distance, direction: direction });
                    }
                });
            };

            connectAdjacent(ys.map(y => Array.from(points.values()).filter(point => point.y === y)));
            connectAdjacent(xs.map(x => Array.from(points.values()).filter(point => point.x === x)));

            return {
                points: points,
                edges: edges,
                obstacles: obstacles,
                fallbackObstacles: fallbackObstacles,
                startKey: pointKey(start),
                endKey: pointKey(end),
                routeKey: pointKey(route)
            };
        }

        function pointKey(point) {
            return point.x + ',' + point.y;
        }

        function isInsideObstacle(point, obstacle) {
            return point.x > obstacle.left && point.x < obstacle.right &&
                point.y > obstacle.top && point.y < obstacle.bottom;
        }

        function isConnectionSegmentClear(first, second, obstacles) {
            return !obstacles.some(obstacle => {
                if (first.y === second.y) {
                    return first.y > obstacle.top && first.y < obstacle.bottom &&
                        Math.max(Math.min(first.x, second.x), obstacle.left) <
                        Math.min(Math.max(first.x, second.x), obstacle.right);
                }
                return first.x > obstacle.left && first.x < obstacle.right &&
                    Math.max(Math.min(first.y, second.y), obstacle.top) <
                    Math.min(Math.max(first.y, second.y), obstacle.bottom);
            });
        }

        function findNearestRoutePoint(graph, requestedRoute) {
            if (graph.points.has(graph.routeKey)) return graph.points.get(graph.routeKey);
            return Array.from(graph.points.values()).reduce((nearest, point) => {
                const distance = Math.hypot(point.x - requestedRoute.x, point.y - requestedRoute.y);
                return !nearest || distance < nearest.distance
                    ? { point: point, distance: distance }
                    : nearest;
            }, null).point;
        }

        function findOrthogonalPath(graph, start, end) {
            const startKey = pointKey(start);
            const endKey = pointKey(end);
            if (startKey === endKey) return [start];

            const distances = new Map();
            const previous = new Map();
            const visited = new Set();
            const stateKey = (key, direction) => key + '|' + direction;
            const initialState = stateKey(startKey, '');
            distances.set(initialState, 0);

            while (true) {
                let currentState = null;
                let currentDistance = Infinity;
                distances.forEach((distance, key) => {
                    if (!visited.has(key) && distance < currentDistance) {
                        currentState = key;
                        currentDistance = distance;
                    }
                });
                if (currentState === null) break;

                const separator = currentState.lastIndexOf('|');
                const currentKey = currentState.slice(0, separator);
                const currentDirection = currentState.slice(separator + 1);
                if (currentKey === endKey) {
                    const path = [];
                    let state = currentState;
                    while (state) {
                        const key = state.slice(0, state.lastIndexOf('|'));
                        path.push(graph.points.get(key));
                        state = previous.get(state);
                    }
                    return path.reverse();
                }

                visited.add(currentState);
                (graph.edges.get(currentKey) || []).forEach(edge => {
                    const nextState = stateKey(edge.key, edge.direction);
                    if (visited.has(nextState)) return;
                    const turnPenalty = currentDirection && currentDirection !== edge.direction ? 20 : 0;
                    const nextDistance = currentDistance + edge.distance + turnPenalty;
                    if (nextDistance < (distances.get(nextState) || Infinity)) {
                        distances.set(nextState, nextDistance);
                        previous.set(nextState, currentState);
                    }
                });
            }

            const fallbackPaths = [
                [start, { x: end.x, y: start.y }, end],
                [start, { x: start.x, y: end.y }, end]
            ];
            const safeFallbacks = fallbackPaths.filter(path =>
                path.slice(1).every((point, index) =>
                    isConnectionSegmentClear(path[index], point, graph.obstacles)
                )
            );
            if (safeFallbacks.length) {
                const pathLength = path => path.slice(1).reduce((distance, point, index) =>
                    distance + Math.abs(point.x - path[index].x) +
                        Math.abs(point.y - path[index].y),
                    0
                );
                return safeFallbacks.sort((first, second) =>
                    pathLength(first) - pathLength(second)
                )[0];
            }

            if (graph.fallbackObstacles) {
                const fallbackGraph = createConnectionRouteGraph(
                    start,
                    end,
                    { x: (start.x + end.x) / 2, y: (start.y + end.y) / 2 },
                    graph.fallbackObstacles
                );
                const fallbackPath = findOrthogonalPath(fallbackGraph, start, end);
                if (fallbackPath) {
                    console.warn('Cable route crosses another cable because no clear route is available.');
                    return fallbackPath;
                }
            }

            console.error('Unable to find an obstacle-free orthogonal cable route.');
            return [start, { x: end.x, y: start.y }, end];
        }

        function simplifyConnectionPoints(points) {
            const distinct = points.filter((point, index) =>
                index === 0 || point.x !== points[index - 1].x || point.y !== points[index - 1].y
            );
            return distinct.filter((point, index) => {
                if (index === 0 || index === distinct.length - 1) return true;
                const previous = distinct[index - 1];
                const next = distinct[index + 1];
                const isBetween = (value, first, second) =>
                    value >= Math.min(first, second) && value <= Math.max(first, second);
                const isStraightVertical = previous.x === point.x && point.x === next.x &&
                    isBetween(point.y, previous.y, next.y);
                const isStraightHorizontal = previous.y === point.y && point.y === next.y &&
                    isBetween(point.x, previous.x, next.x);
                return !isStraightVertical && !isStraightHorizontal;
            });
        }

        function getConnectionPath(points) {
            return points.map((point, index) =>
                (index === 0 ? 'M ' : ' L ') + point.x + ' ' + point.y
            ).join('');
        }

        function projectPointOntoConnection(points, requestedPoint) {
            let distanceAlong = 0;
            let nearest = {
                point: points[0],
                distance: Infinity,
                distanceAlong: 0
            };

            for (let index = 1; index < points.length; index++) {
                const start = points[index - 1];
                const end = points[index];
                const deltaX = end.x - start.x;
                const deltaY = end.y - start.y;
                const segmentLengthSquared = deltaX * deltaX + deltaY * deltaY;
                const segmentLength = Math.sqrt(segmentLengthSquared);
                const ratio = segmentLengthSquared === 0
                    ? 0
                    : Math.max(0, Math.min(1, (
                        (requestedPoint.x - start.x) * deltaX +
                        (requestedPoint.y - start.y) * deltaY
                    ) / segmentLengthSquared));
                const point = {
                    x: start.x + deltaX * ratio,
                    y: start.y + deltaY * ratio
                };
                const distance = Math.hypot(requestedPoint.x - point.x, requestedPoint.y - point.y);
                if (distance < nearest.distance) {
                    nearest = {
                        point: point,
                        distance: distance,
                        distanceAlong: distanceAlong + segmentLength * ratio
                    };
                }
                distanceAlong += segmentLength;
            }

            return nearest;
        }

        function addConnectionRoutePoint(connection, geometry, event) {
            const requestedPoint = getCanvasPoint(event.clientX, event.clientY);
            const projection = projectPointOntoConnection(geometry.points, requestedPoint);
            if (projection.distance > 20) return;

            const insertion = insertConnectionRoutePoint(connection, geometry, projection);
            if (!insertion.inserted) return;
            renderAll();
        }

        function insertConnectionRoutePoint(connection, geometry, projection) {
            const routes = geometry.routes.map(route => ({ x: route.x, y: route.y }));
            const existingIndex = routes.findIndex(route =>
                Math.hypot(route.x - projection.point.x, route.y - projection.point.y) < 4
            );
            if (existingIndex >= 0) {
                setConnectionRoutePoints(connection, routes);
                return { index: existingIndex, inserted: false };
            }

            const insertAt = routes.findIndex(route =>
                projectPointOntoConnection(geometry.points, route).distanceAlong > projection.distanceAlong
            );
            const routeIndex = insertAt < 0 ? routes.length : insertAt;
            routes.splice(routeIndex, 0, projection.point);
            setConnectionRoutePoints(connection, routes);
            return { index: routeIndex, inserted: true };
        }

        function removeConnectionRoutePoint(event, connection, routeIndex, geometry) {
            event.preventDefault();
            event.stopPropagation();
            const routes = geometry.routes.map(route => ({ x: route.x, y: route.y }));
            routes.splice(routeIndex, 1);
            setConnectionRoutePoints(connection, routes);
            renderAll();
        }

        function setConnectionRoutePoints(connection, routes) {
            const trunkGroup = renderedConnectionTrunkGroups.get(connection);
            const relatedConnections = trunkGroup
                ? trunkGroup.members
                : connection.busId
                    ? connections.filter(item => item.busId === connection.busId)
                    : [connection];
            relatedConnections.forEach(item => {
                item.routePoints = routes.map(point => ({ x: point.x, y: point.y }));
                delete item.routeOffset;
            });
        }

        function resetConnectionRoute(event, connection) {
            event.preventDefault();
            event.stopPropagation();
            const trunkGroup = renderedConnectionTrunkGroups.get(connection);
            const relatedConnections = trunkGroup
                ? trunkGroup.members
                : connection.busId
                    ? connections.filter(item => item.busId === connection.busId)
                    : [connection];
            relatedConnections.forEach(item => {
                delete item.routePoints;
                delete item.routeOffset;
            });
            if (!trunkGroup && connection.busId && relatedConnections.length) {
                const firstConnection = relatedConnections[0];
                const source = nodes.find(node => node.id === firstConnection.from);
                const target = nodes.find(node => node.id === firstConnection.to);
                if (source && target) {
                    const geometry = getConnectionGeometry(
                        firstConnection,
                        source,
                        target,
                        getOccupiedCableObstacles(firstConnection)
                    );
                    firstConnection.busAnchorPortSide = firstConnection.busAnchorSide === 'to'
                        ? geometry.targetPortSide
                        : geometry.sourcePortSide;
                    const routePoint = getConnectionBranchRoutePoint(
                        geometry,
                        firstConnection.busAnchorSide
                    );
                    relatedConnections.forEach(item => {
                        item.routePoints = [{ x: routePoint.x, y: routePoint.y }];
                    });
                }
            }
            renderAll();
        }

        function getSimpleConnectionPath(start, end, route) {
            return getConnectionPath([
                start,
                { x: route.x, y: start.y },
                route,
                { x: end.x, y: route.y },
                end
            ]);
        }

        function updateConnectionRoute(connection, line, handles) {
            const trunkGroup = renderedConnectionTrunkGroups.get(connection);
            if (trunkGroup) {
                updateConnectionTrunkGroup(trunkGroup, handles);
                return;
            }
            const source = nodes.find(node => node.id === connection.from);
            const target = nodes.find(node => node.id === connection.to);
            if (!source || !target) return;
            const occupiedCableObstacles = getOccupiedCableObstacles(connection);
            const geometry = getConnectionGeometry(
                connection,
                source,
                target,
                occupiedCableObstacles
            );
            line.setAttribute('d', getConnectionPath(geometry.points));
            geometry.routes.forEach((route, index) => {
                if (!handles[index]) return;
                handles[index].setAttribute('cx', route.x);
                handles[index].setAttribute('cy', route.y);
            });
            renderedConnectionPaths.set(
                connection,
                getConnectionObstacles(geometry.routingPoints || geometry.points)
            );
        }

        function applyZoom() {
            const canvasWidth = getCurrentCanvasWidth();
            const canvasHeight = getCurrentCanvasHeight();
            canvasScrollContent.style.width = canvasWidth * zoomLevel + 'px';
            canvasScrollContent.style.height = canvasHeight * zoomLevel + 'px';
            diagramContent.style.width = canvasWidth + 'px';
            diagramContent.style.height = canvasHeight + 'px';
            diagramContent.style.transform = 'scale(' + zoomLevel + ')';
            canvasArea.style.backgroundSize = (GRID_SIZE * zoomLevel) + 'px ' + (GRID_SIZE * zoomLevel) + 'px';
            document.getElementById('zoom-level').innerText = Math.round(zoomLevel * 100) + '%';
        }

        function getDiagramExportBounds() {
            const bounds = {
                minX: Infinity,
                minY: Infinity,
                maxX: -Infinity,
                maxY: -Infinity
            };
            const includePoint = (x, y) => {
                bounds.minX = Math.min(bounds.minX, x);
                bounds.minY = Math.min(bounds.minY, y);
                bounds.maxX = Math.max(bounds.maxX, x);
                bounds.maxY = Math.max(bounds.maxY, y);
            };

            nodes.forEach(node => {
                if (node.type === 'Door') {
                    const center = getNodeCenter(node);
                    const radians = (node.rotation || 0) * Math.PI / 180;
                    const extent = 45 * (Math.abs(Math.cos(radians)) + Math.abs(Math.sin(radians)));
                    includePoint(center.x - extent, center.y - extent);
                    includePoint(center.x + extent, center.y + extent);
                    return;
                }
                const size = getNodeCanvasSize(node);
                includePoint(node.x, node.y);
                includePoint(node.x + size.width, node.y + size.height);
            });
            const underlayElement = document.querySelector('#underlay-layer img');
            if (underlayElement) {
                includePoint(underlayElement.offsetLeft, underlayElement.offsetTop);
                includePoint(
                    underlayElement.offsetLeft + underlayElement.offsetWidth,
                    underlayElement.offsetTop + underlayElement.offsetHeight
                );
            }
            rooms.forEach(room => room.points.forEach(point => includePoint(point.x, point.y)));
            walls.forEach(wall => {
                includePoint(wall.x1, wall.y1);
                includePoint(wall.x2, wall.y2);
            });
            svgLayer.querySelectorAll('.connection-line:not(.connection-preview), .room-label, .text-annotation, .dimension-line:not(.dimension-preview), .dimension-label')
                .forEach(element => {
                    const box = element.getBBox();
                    includePoint(box.x, box.y);
                    includePoint(box.x + box.width, box.y + box.height);
                });

            return Number.isFinite(bounds.minX) ? bounds : null;
        }

        function autoFitCanvasArea() {
            const floor = getCurrentFloor();
            const bounds = getDiagramExportBounds();
            if (!floor || !bounds) return false;

            if (historyTimer) clearTimeout(historyTimer);
            historyTimer = null;
            commitHistorySnapshot();

            const margin = 100;
            const offsetX = margin - Math.floor(bounds.minX / GRID_SIZE) * GRID_SIZE;
            const offsetY = margin - Math.floor(bounds.minY / GRID_SIZE) * GRID_SIZE;
            const minWidth = Math.ceil(
                Math.max(1, canvasArea.clientWidth / zoomLevel) / GRID_SIZE
            ) * GRID_SIZE;
            const minHeight = Math.ceil(
                Math.max(1, canvasArea.clientHeight / zoomLevel) / GRID_SIZE
            ) * GRID_SIZE;
            const canvasWidth = Math.ceil(
                Math.max(minWidth, bounds.maxX + offsetX + margin) / GRID_SIZE
            ) * GRID_SIZE;
            const canvasHeight = Math.ceil(
                Math.max(minHeight, bounds.maxY + offsetY + margin) / GRID_SIZE
            ) * GRID_SIZE;

            if (offsetX === 0 && offsetY === 0 &&
                canvasWidth === getCurrentCanvasWidth() &&
                canvasHeight === getCurrentCanvasHeight()) return false;

            nodes.forEach(node => {
                node.x += offsetX;
                node.y += offsetY;
            });
            connections.forEach(connection => {
                (connection.routePoints || []).forEach(point => {
                    point.x += offsetX;
                    point.y += offsetY;
                });
            });
            walls.forEach(wall => {
                wall.x1 += offsetX;
                wall.y1 += offsetY;
                wall.x2 += offsetX;
                wall.y2 += offsetY;
            });
            rooms.forEach(room => room.points.forEach(point => {
                point.x += offsetX;
                point.y += offsetY;
            }));
            annotations.forEach(annotation => {
                annotation.x += offsetX;
                annotation.y += offsetY;
            });
            dimensions.forEach(dimension => {
                if (dimension.start) {
                    dimension.start.x += offsetX;
                    dimension.start.y += offsetY;
                }
                if (dimension.end) {
                    dimension.end.x += offsetX;
                    dimension.end.y += offsetY;
                }
            });
            floor.underlay.x += offsetX;
            floor.underlay.y += offsetY;
            floor.canvasWidth = canvasWidth;
            floor.canvasHeight = canvasHeight;
            clearPdfAreaSelection();
            applyZoom();
            canvasArea.scrollLeft = 0;
            canvasArea.scrollTop = 0;
            saveCurrentFloor();
            renderAll();
            if (historyTimer) clearTimeout(historyTimer);
            historyTimer = null;
            commitHistorySnapshot();
            return true;
        }

        function drawExportSvgElement(context, element) {
            const type = element.tagName.toLowerCase();
            if (element.classList.contains('connection-route-handle') ||
                element.classList.contains('room-resize-handle') ||
                element.classList.contains('alignment-guide') ||
                element.classList.contains('free-wall-preview') ||
                element.classList.contains('connection-preview') ||
                element.classList.contains('dimension-preview') ||
                element.classList.contains('dimension-hit-area')) return;

            const style = getComputedStyle(element);
            context.save();
            context.strokeStyle = style.stroke;
            context.fillStyle = style.fill;
            context.lineWidth = parseFloat(style.strokeWidth) || 1;
            context.lineCap = style.strokeLinecap || 'butt';
            context.lineJoin = style.strokeLinejoin || 'miter';
            const dash = style.strokeDasharray;
            context.setLineDash(
                dash && dash !== 'none'
                    ? dash.split(/[ ,]+/).map(value => parseFloat(value)).filter(Number.isFinite)
                    : []
            );

            if (type === 'path') {
                const path = new Path2D(element.getAttribute('d') || '');
                context.stroke(path);
            } else if (type === 'line') {
                context.beginPath();
                context.moveTo(
                    parseFloat(element.getAttribute('x1')) || 0,
                    parseFloat(element.getAttribute('y1')) || 0
                );
                context.lineTo(
                    parseFloat(element.getAttribute('x2')) || 0,
                    parseFloat(element.getAttribute('y2')) || 0
                );
                context.stroke();
            } else if (type === 'circle') {
                context.beginPath();
                context.arc(
                    parseFloat(element.getAttribute('cx')) || 0,
                    parseFloat(element.getAttribute('cy')) || 0,
                    parseFloat(element.getAttribute('r')) || 0,
                    0,
                    Math.PI * 2
                );
                if (style.fill !== 'none') context.fill();
                if (style.stroke !== 'none') context.stroke();
            } else if (type === 'polygon') {
                const points = (element.getAttribute('points') || '')
                    .trim()
                    .split(/[ ,]+/)
                    .map(value => parseFloat(value));
                if (points.length >= 4) {
                    context.beginPath();
                    context.moveTo(points[0], points[1]);
                    for (let index = 2; index + 1 < points.length; index += 2) {
                        context.lineTo(points[index], points[index + 1]);
                    }
                    context.closePath();
                    if (style.fill !== 'none' && style.fill !== 'rgba(0, 0, 0, 0)') {
                        context.fill();
                    }
                    if (style.stroke !== 'none') context.stroke();
                }
            } else if (type === 'text') {
                context.font = style.font;
                context.textAlign = style.textAnchor === 'middle'
                    ? 'center'
                    : style.textAnchor === 'end' ? 'right' : 'left';
                context.textBaseline = style.dominantBaseline === 'middle'
                    ? 'middle'
                    : 'alphabetic';
                context.fillText(
                    element.textContent,
                    parseFloat(element.getAttribute('x')) || 0,
                    parseFloat(element.getAttribute('y')) || 0
                );
            }
            context.restore();
        }

        function drawExportNode(context, node, element) {
            if (node.type === 'Door') {
                const symbol = element.querySelector('.door-symbol');
                if (!symbol) return;
                const width = 90;
                const height = 90;
                context.save();
                context.translate(element.offsetLeft + width / 2, element.offsetTop + height / 2);
                context.rotate((node.rotation || 0) * Math.PI / 180);
                context.translate(-width / 2, -height / 2);
                if (node.flipSwing && node.flipHinge) {
                    context.translate(90, 90);
                    context.scale(-1, -1);
                } else if (node.flipSwing) {
                    context.translate(0, 90);
                    context.scale(1, -1);
                } else if (node.flipHinge) {
                    context.translate(90, 0);
                    context.scale(-1, 1);
                }
                context.strokeStyle = getComputedStyle(symbol).color;
                context.lineWidth = parseFloat(getComputedStyle(symbol).strokeWidth) || 1.6;
                context.lineCap = 'round';
                context.beginPath();
                context.moveTo(22.5, 45);
                context.lineTo(22.5, 0);
                context.stroke();
                context.stroke(new Path2D('M 22.5 0 A 45 45 0 0 1 67.5 45'));
                context.restore();
                return;
            }

            const image = element.querySelector('.node-image');
            if (image) {
                const boxWidth = image.offsetWidth || 38;
                const boxHeight = image.offsetHeight || 38;
                const naturalWidth = image.naturalWidth || boxWidth;
                const naturalHeight = image.naturalHeight || boxHeight;
                const fitScale = Math.min(boxWidth / naturalWidth, boxHeight / naturalHeight);
                const drawWidth = naturalWidth * fitScale;
                const drawHeight = naturalHeight * fitScale;
                const boxLeft = element.offsetLeft + image.offsetLeft;
                const boxTop = element.offsetTop + image.offsetTop;
                context.drawImage(
                    image,
                    boxLeft + (boxWidth - drawWidth) / 2,
                    boxTop + (boxHeight - drawHeight) / 2,
                    drawWidth,
                    drawHeight
                );
            } else {
                const icon = element.querySelector('.node-icon');
                const iconGlyph = icon && icon.querySelector('i');
                if (icon && iconGlyph) {
                    const iconStyle = getComputedStyle(iconGlyph, '::before');
                    const match = iconStyle.content.match(/\\([0-9a-f]{1,6})/i);
                    const glyph = match
                        ? String.fromCodePoint(parseInt(match[1], 16))
                        : iconStyle.content.replace(/^["']|["']$/g, '');
                    if (glyph && glyph !== 'none') {
                        context.fillStyle = getComputedStyle(icon).color;
                        context.font = iconStyle.fontWeight + ' ' +
                            iconStyle.fontSize + ' ' + iconStyle.fontFamily;
                        context.textAlign = 'center';
                        context.textBaseline = 'middle';
                        context.fillText(
                            glyph,
                            element.offsetLeft + icon.offsetLeft + icon.offsetWidth / 2,
                            element.offsetTop + icon.offsetTop + icon.offsetHeight / 2
                        );
                    }
                }
            }

            const title = element.querySelector('.node-title');
            if (title) {
                const style = getComputedStyle(title);
                const centerX = element.offsetLeft + title.offsetLeft + title.offsetWidth / 2;
                const centerY = element.offsetTop + title.offsetTop + title.offsetHeight / 2;
                const maxWidth = title.clientWidth;
                let text = title.textContent;
                context.font = style.font;
                while (maxWidth > 0 && text.length > 1 &&
                    context.measureText(text + '…').width > maxWidth) {
                    text = text.slice(0, -1);
                }
                if (text !== title.textContent) text += '…';
                context.fillStyle = style.color;
                context.textAlign = 'center';
                context.textBaseline = 'middle';
                context.fillText(text, centerX, centerY);
            }

        }

        function drawExportTitleBlock(context, floor, canvasWidth, canvasHeight) {
            const boxWidth = 430;
            const boxHeight = 108;
            const x = canvasWidth - boxWidth - 18;
            const y = canvasHeight - boxHeight - 18;
            const isBlueprint = document.documentElement.dataset.theme === 'blueprint';
            context.save();
            context.strokeStyle = isBlueprint ? '#d7edff' : '#334155';
            context.fillStyle = isBlueprint ? 'rgba(11, 41, 72, 0.96)' : '#ffffff';
            context.fillRect(x, y, boxWidth, boxHeight);
            context.lineWidth = 2;
            context.strokeRect(x, y, boxWidth, boxHeight);
            context.fillStyle = isBlueprint ? '#ffffff' : '#1e293b';
            context.font = '600 10px "Segoe UI", Tahoma, sans-serif';
            context.textAlign = 'left';
            context.textBaseline = 'middle';
            const totalCableLength = connections.reduce((sum, connection) =>
                sum + calculateCableLength(connection), 0);
            const fields = [
                ['โครงการ', floor.titleBlock.projectName || '-'],
                ['ชั้น', floor.name],
                ['ผู้เขียนแบบ', floor.titleBlock.drawnBy || '-'],
                ['วันที่', floor.titleBlock.date || '-'],
                ['มาตราส่วน', floor.titleBlock.scale || '1:100'],
                ['อุปกรณ์', nodes.filter(node => node.type !== 'Door').length + ' ชิ้น'],
                ['ความยาวสาย', totalCableLength.toFixed(1) + ' ม.'],
                ['ชนิดสาย', connections.length + ' เส้น']
            ];
            const columnWidth = boxWidth / 4;
            const rowHeight = boxHeight / 2;
            fields.forEach((field, index) => {
                const column = index % 4;
                const row = Math.floor(index / 4);
                const cellX = x + column * columnWidth;
                const cellY = y + row * rowHeight;
                context.strokeRect(cellX, cellY, columnWidth, rowHeight);
                context.fillText(field[0], cellX + 6, cellY + 16);
                context.font = '400 10px "Segoe UI", Tahoma, sans-serif';
                context.fillText(field[1].slice(0, 20), cellX + 6, cellY + 34);
                context.font = '600 10px "Segoe UI", Tahoma, sans-serif';
            });
            context.restore();
        }

        async function createDiagramExportCanvas(cropBounds) {
            const bounds = cropBounds || getDiagramExportBounds();
            if (!bounds) {
                throw new Error('ไม่มีอุปกรณ์หรือห้องในชั้นนี้ให้ส่งออก');
            }

            const imageElements = Array.from(nodesLayer.querySelectorAll('.node-image'));
            await Promise.all(imageElements.map(image => image.decode()));
            if (document.fonts && document.fonts.ready) await document.fonts.ready;

            const isCrop = Boolean(cropBounds);
            const margin = isCrop ? 0 : 32;
            const titleHeight = isCrop ? 0 : 42;
            const left = isCrop
                ? Math.max(0, Math.floor(bounds.minX))
                : Math.floor((bounds.minX - margin) / GRID_SIZE) * GRID_SIZE;
            const top = isCrop
                ? Math.max(0, Math.floor(bounds.minY))
                : Math.floor((bounds.minY - margin) / GRID_SIZE) * GRID_SIZE;
            const right = isCrop
                ? Math.min(getCurrentCanvasWidth(), Math.ceil(bounds.maxX))
                : Math.ceil((bounds.maxX + margin) / GRID_SIZE) * GRID_SIZE;
            const bottom = isCrop
                ? Math.min(getCurrentCanvasHeight(), Math.ceil(bounds.maxY))
                : Math.ceil((bounds.maxY + margin) / GRID_SIZE) * GRID_SIZE;
            if (right <= left || bottom <= top) {
                throw new Error('พื้นที่ที่เลือกมีขนาดไม่ถูกต้อง');
            }
            const scale = 2;
            const canvas = document.createElement('canvas');
            canvas.width = Math.max(1, (right - left) * scale);
            canvas.height = Math.max(1, (bottom - top + titleHeight) * scale);

            const context = canvas.getContext('2d');
            if (!context) throw new Error('เบราว์เซอร์ไม่สามารถสร้างภาพแผนผังได้');
            context.scale(scale, scale);
            context.fillStyle =
                document.documentElement.dataset.theme === 'blueprint'
                    ? '#0b2948'
                    : '#ffffff';
            context.fillRect(0, 0, canvas.width / scale, canvas.height / scale);

            const floor = floors.find(item => item.id === currentFloorId);
            if (!isCrop) {
                context.fillStyle =
                    document.documentElement.dataset.theme === 'blueprint'
                        ? '#ffffff'
                        : '#1e293b';
                context.font = '600 18px "Segoe UI", Tahoma, sans-serif';
                context.textAlign = 'left';
                context.textBaseline = 'middle';
                context.fillText(
                    'แผนผังเครือข่าย' + (floor ? ' · ' + floor.name : ''),
                    margin,
                    22
                );
            }

            context.save();
            context.translate(-left, titleHeight - top);
            const floorForExport = floors.find(item => item.id === currentFloorId);
            if (floorForExport &&
                (floorForExport.underlay.url || floorForExport.underlay.dataUrl)) {
                const underlayImage = await new Promise((resolve, reject) => {
                    const image = new Image();
                    image.onload = () => resolve(image);
                    image.onerror = () => reject(new Error('ไม่สามารถโหลดรูปแปลนสำหรับส่งออกได้'));
                    image.src = floorForExport.underlay.url || floorForExport.underlay.dataUrl;
                });
                context.save();
                context.globalAlpha = floorForExport.underlay.opacity / 100;
                const underlayScale = floorForExport.underlay.scale / 100;
                context.drawImage(
                    underlayImage,
                    floorForExport.underlay.x,
                    floorForExport.underlay.y,
                    underlayImage.naturalWidth * underlayScale,
                    underlayImage.naturalHeight * underlayScale
                );
                context.restore();
            }
            context.beginPath();
            context.strokeStyle =
                document.documentElement.dataset.theme === 'blueprint'
                    ? 'rgba(166, 210, 245, 0.35)'
                    : '#e2e8f0';
            context.lineWidth = 0.7;
            for (let x = Math.ceil(left / GRID_SIZE) * GRID_SIZE; x <= right; x += GRID_SIZE) {
                context.moveTo(x, top);
                context.lineTo(x, bottom);
            }
            for (let y = Math.ceil(top / GRID_SIZE) * GRID_SIZE; y <= bottom; y += GRID_SIZE) {
                context.moveTo(left, y);
                context.lineTo(right, y);
            }
            context.stroke();

            Array.from(svgLayer.children).forEach(element =>
                drawExportSvgElement(context, element)
            );

            const nodeElements = new Map(
                Array.from(nodesLayer.querySelectorAll('.network-node'))
                    .map(element => [element.dataset.id, element])
            );
            nodes.forEach(node => {
                const element = nodeElements.get(node.id);
                if (element) drawExportNode(context, node, element);
            });
            context.restore();
            if (floorForExport && floorForExport.titleBlock.enabled) {
                drawExportTitleBlock(context, floorForExport, canvas.width / scale, canvas.height / scale);
            }
            return canvas;
        }

        function reportExportError(error) {
            console.error('Diagram export failed', error);
            alert('ส่งออกแผนผังไม่สำเร็จ: ' +
                (error && error.message ? error.message : 'เกิดข้อผิดพลาด'));
        }

        function getDiagramExportFilename() {
            const floor = floors.find(item => item.id === currentFloorId);
            const floorName = floor ? floor.name : 'diagram';
            const safeName = floorName.replace(/[\\/:*?"<>|]+/g, '-').trim() || 'diagram';
            return 'network-diagram-' + safeName + '.png';
        }

        async function exportDiagramPng() {
            let canvas;
            try {
                canvas = await createDiagramExportCanvas();
                const blob = await new Promise((resolve, reject) => {
                    try {
                        canvas.toBlob(result => {
                            if (result) resolve(result);
                            else reject(new Error('เบราว์เซอร์ไม่สามารถสร้างไฟล์ PNG ได้'));
                        }, 'image/png');
                    } catch (error) {
                        reject(error);
                    }
                });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = getDiagramExportFilename();
                link.click();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            } catch (error) {
                reportExportError(error);
            }
        }

        async function printDiagram() {
            if (isPdfAreaSelectionMode || pdfAreaSelectionStart) {
                alert('ลากคลุมพื้นที่บนแผนผังก่อนพิมพ์ PDF');
                return;
            }

            let afterPrintHandler = null;
            try {
                const canvas = await createDiagramExportCanvas(selectedPdfArea);
                const image = document.createElement('img');
                image.alt = 'แผนผังเครือข่าย';
                image.src = canvas.toDataURL('image/png');
                await image.decode();

                const preview = document.getElementById('print-preview');
                preview.replaceChildren(image);
                document.body.classList.add('printing-diagram');
                afterPrintHandler = () => {
                    document.body.classList.remove('printing-diagram');
                    preview.replaceChildren();
                };
                window.addEventListener('afterprint', afterPrintHandler, { once: true });
                window.print();
            } catch (error) {
                if (afterPrintHandler) {
                    window.removeEventListener('afterprint', afterPrintHandler);
                }
                document.body.classList.remove('printing-diagram');
                document.getElementById('print-preview').replaceChildren();
                reportExportError(error);
            }
        }

        function setZoom(value) {
            const viewportX = canvasArea.scrollLeft / zoomLevel;
            const viewportY = canvasArea.scrollTop / zoomLevel;
            zoomLevel = Math.max(0.5, Math.min(2, Math.round(value * 100) / 100));
            applyZoom();
            canvasArea.scrollLeft = viewportX * zoomLevel;
            canvasArea.scrollTop = viewportY * zoomLevel;
        }

        function setZoomAtPoint(value, clientX, clientY) {
            const rect = canvasArea.getBoundingClientRect();
            const offsetXFromViewport = clientX - rect.left;
            const offsetYFromViewport = clientY - rect.top;
            const worldX = (canvasArea.scrollLeft + offsetXFromViewport) / zoomLevel;
            const worldY = (canvasArea.scrollTop + offsetYFromViewport) / zoomLevel;
            const nextZoom = Math.max(0.5, Math.min(2, Math.round(value * 100) / 100));
            if (nextZoom === zoomLevel) return;
            zoomLevel = nextZoom;
            applyZoom();
            canvasArea.scrollLeft = worldX * zoomLevel - offsetXFromViewport;
            canvasArea.scrollTop = worldY * zoomLevel - offsetYFromViewport;
        }

        function adjustZoom(amount) {
            setZoom(zoomLevel + amount);
        }

        function resetZoom() {
            setZoom(1);
        }

        // ระบบลากย้ายตำแหน่ง
        function startDrag(e, node) {
            if (e.button !== 0) return;
            if (isSpacePressed) {
                startCanvasPan(e);
                return;
            }
            selectedNodeId = node.id;
            selectedTrunkTargetId = null;
            updateConnectionTrunkSelection();
            selectedRoom = null;
            selectedAnnotation = null;
            selectedDimension = null;
            syncTextStyleToolbar();
            syncDoorRotationControl();
            document.querySelectorAll('.network-node.selected').forEach(item => item.classList.remove('selected'));
            const selectedElement = document.querySelector('.network-node[data-id="' + CSS.escape(node.id) + '"]');
            if (selectedElement) selectedElement.classList.add('selected');
            if (selectedCableType) {
                startConnectionDrag(e, node);
                return;
            }
            if (isMarqueeSelected('node', node)) {
                startGroupMove(e);
                return;
            }
            marqueeSelected = [];
            selectedWall = null;
            syncTextStyleToolbar();
            if (isRoomMode || isRoomEraseMode || isDoorMode) return;
            const point = getCanvasPoint(e.clientX, e.clientY);
            draggedNode = node;
            draggedNodeStart = { x: e.clientX, y: e.clientY };
            draggedNodeMoved = false;
            offsetX = point.x - node.x;
            offsetY = point.y - node.y;
        }

        function startRoomResize(e, room) {
            if (e.button !== 0 || isRoomMode) return;
            e.stopPropagation();
            e.preventDefault();
            const bounds = getRoomBounds(room);
            resizingRoom = {
                startX: e.clientX,
                startY: e.clientY,
                bounds: bounds,
                startPoints: room.points.map(point => ({ x: point.x, y: point.y })),
                startWalls: walls.map(wall => ({ ...wall })),
                startRooms: rooms.map(item => ({
                    ...item,
                    points: item.points.map(point => ({ x: point.x, y: point.y }))
                }))
            };
        }

        function startRoomMove(e, room) {
            if (e.button !== 0) return;
            if (isDoorMode) return;
            if (isMarqueeSelected('room', room)) {
                e.preventDefault();
                e.stopPropagation();
                startGroupMove(e);
                return;
            }
            if (isRoomMode || isRoomEraseMode) return;
            e.preventDefault();
            e.stopPropagation();
            selectedRoom = room;
            selectedAnnotation = null;
            selectedDimension = null;
            selectedNodeId = null;
            selectedWall = null;
            syncTextStyleToolbar();
            const boundaryWalls = walls.filter(wall => roomUsesWall(room, wall));
            const boundaryWallIndexes = walls
                .map((wall, index) => roomUsesWall(room, wall) ? index : -1)
                .filter(index => index >= 0);
            const movedWallIndexes = boundaryWallIndexes.filter(index =>
                !rooms.some(item => item.id !== room.id &&
                    roomUsesWall(item, walls[index]))
            );
            const movedWallIndexSet = new Set(movedWallIndexes);
            const wallSegments = Array.from(svgLayer.querySelectorAll('.room-wall'))
                .filter(line => movedWallIndexSet.has(Number(line.dataset.wallIndex)))
                .map(line => ({
                    element: line,
                    x1: Number(line.getAttribute('x1')),
                    y1: Number(line.getAttribute('y1')),
                    x2: Number(line.getAttribute('x2')),
                    y2: Number(line.getAttribute('y2'))
                }));
            movingRoom = {
                roomId: room.id,
                start: getCanvasPoint(e.clientX, e.clientY),
                boundaryWallIndexes,
                wallSegments,
                attachedDoors: getDoorsSnappedToWalls(boundaryWalls).map(item => ({
                    ...item,
                    element: Array.from(nodesLayer.querySelectorAll('.network-node'))
                        .find(element => element.dataset.id === item.door.id)
                })),
                startRooms: rooms.map(item => ({
                    ...item,
                    points: item.points.map(point => ({ x: point.x, y: point.y }))
                })),
                startWalls: walls.map(wall => ({ ...wall }))
            };
        }

        window.onmousemove = (e) => {
            if (pendingRoomLabelDrag) {
                const deltaX = e.clientX - pendingRoomLabelDrag.clientX;
                const deltaY = e.clientY - pendingRoomLabelDrag.clientY;
                if (Math.hypot(deltaX, deltaY) < 5) return;
                const pending = pendingRoomLabelDrag;
                pendingRoomLabelDrag = null;
                startRoomMove({
                    button: 0,
                    clientX: pending.clientX,
                    clientY: pending.clientY,
                    preventDefault() {},
                    stopPropagation() {}
                }, pending.room);
                if (groupMove) {
                    groupMove.moved = true;
                    moveSelectedGroup(e.clientX, e.clientY);
                } else if (movingRoom) moveRoom(e);
                return;
            }
            if (marqueeSelection) {
                updateMarqueeSelection(e.clientX, e.clientY);
                return;
            }
            if (groupMove) {
                const deltaX = e.clientX - groupMove.startClientX;
                const deltaY = e.clientY - groupMove.startClientY;
                if (!groupMove.moved && Math.hypot(deltaX, deltaY) < 3) return;
                groupMove.moved = true;
                e.preventDefault();
                moveSelectedGroup(e.clientX, e.clientY);
                return;
            }
            if (movingWall) {
                const point = getCanvasPoint(e.clientX, e.clientY);
                const dx = point.x - movingWall.start.x;
                const dy = point.y - movingWall.start.y;
                movingWall.wall.x1 = movingWall.original.x1 + dx;
                movingWall.wall.y1 = movingWall.original.y1 + dy;
                movingWall.wall.x2 = movingWall.original.x2 + dx;
                movingWall.wall.y2 = movingWall.original.y2 + dy;
                if (snapToGridEnabled) {
                    const minDeltaX = movingWall.wall.x1 - Math.round(movingWall.wall.x1 / GRID_SIZE) * GRID_SIZE;
                    const minDeltaY = movingWall.wall.y1 - Math.round(movingWall.wall.y1 / GRID_SIZE) * GRID_SIZE;
                    movingWall.wall.x1 -= minDeltaX;
                    movingWall.wall.y1 -= minDeltaY;
                    movingWall.wall.x2 -= minDeltaX;
                    movingWall.wall.y2 -= minDeltaY;
                }
                const appliedDeltaX = movingWall.wall.x1 - movingWall.original.x1;
                const appliedDeltaY = movingWall.wall.y1 - movingWall.original.y1;
                movingWall.attachedDoors.forEach(item => {
                    item.door.x = item.x + appliedDeltaX;
                    item.door.y = item.y + appliedDeltaY;
                });
                ensureCanvasContainsDiagram(250);
                renderAll();
                return;
            }
            if (movingWallEndpoint) {
                const state = movingWallEndpoint;
                let point = snapCanvasPoint(getCanvasPoint(e.clientX, e.clientY));
                if (e.shiftKey) {
                    point = orthogonalizeWallPoint(state.opposite, point);
                }
                const snap = findNearestWallSnap(point, state.connectedWalls);
                activeWallSnapPoint = snap ? snap.point : null;
                if (snap) point = snap.point;
                updateWallEndpointPosition(state, point);
                ensureCanvasContainsDiagram(250);
                renderAll();
                return;
            }
            if (movingAnnotation) {
                const point = getCanvasPoint(e.clientX, e.clientY);
                movingAnnotation.annotation.x = snapToGridEnabled
                    ? Math.round(point.x / GRID_SIZE) * GRID_SIZE
                    : point.x;
                movingAnnotation.annotation.y = snapToGridEnabled
                    ? Math.round(point.y / GRID_SIZE) * GRID_SIZE
                    : point.y;
                renderAll();
                return;
            }
            if (freeWallPreview && isFreeWallMode && freeWallPoints.length) {
                const point = getFreeWallPoint(getCanvasPoint(e.clientX, e.clientY));
                const previewPoints = freeWallPoints.concat(point)
                    .map(item => item.x + ',' + item.y).join(' ');
                freeWallPreview.setAttribute('points', previewPoints);
                updateWallSnapIndicator();
            }
            if (dimensionPreview && pendingDimensionPoint) {
                const point = snapCanvasPoint(getCanvasPoint(e.clientX, e.clientY));
                dimensionPreview.setAttribute('x1', pendingDimensionPoint.x);
                dimensionPreview.setAttribute('y1', pendingDimensionPoint.y);
                dimensionPreview.setAttribute('x2', point.x);
                dimensionPreview.setAttribute('y2', point.y);
            }
            if (underlayDrag) {
                updateUnderlayDrag(e);
                e.preventDefault();
                return;
            }
            if (canvasPanning) {
                canvasArea.scrollLeft = canvasPanning.scrollLeft - (e.clientX - canvasPanning.clientX);
                canvasArea.scrollTop = canvasPanning.scrollTop - (e.clientY - canvasPanning.clientY);
                e.preventDefault();
                return;
            }
            if (pdfAreaSelectionStart) {
                updatePdfAreaRectangle(e.clientX, e.clientY);
                return;
            }
            if (pendingRouteEdit) {
                const point = getCanvasPoint(e.clientX, e.clientY);
                const startPoint = pendingRouteEdit.projection.point;
                if (Math.hypot(point.x - startPoint.x, point.y - startPoint.y) < 5 / zoomLevel) {
                    return;
                }

                const pending = pendingRouteEdit;
                pendingRouteEdit = null;
                e.preventDefault();
                pending.line.dataset.suppressClick = 'true';
                const insertion = insertConnectionRoutePoint(
                    pending.connection,
                    pending.geometry,
                    pending.projection
                );
                const connectionIndex = connections.indexOf(pending.connection);
                const firstBusConnectionIndex = pending.connection.busId
                    ? connections.findIndex(item => item.busId === pending.connection.busId)
                    : connectionIndex;
                renderAll();

                const line = svgLayer.querySelector(
                    'path[data-connection-index="' + connectionIndex + '"]'
                );
                const handles = Array.from(svgLayer.querySelectorAll(
                    '.connection-route-handle[data-connection-index="' +
                    firstBusConnectionIndex + '"]'
                ));
                if (!line || !handles.length) return;

                editingConnection = {
                    connection: pending.connection,
                    line: line,
                    handles: handles,
                    routeIndex: insertion.index
                };
                const routes = pending.connection.routePoints.map(route => ({
                    x: route.x,
                    y: route.y
                }));
                routes[insertion.index] = point;
                setConnectionRoutePoints(pending.connection, routes);
                updateConnectionRoute(
                    pending.connection,
                    editingConnection.line,
                    editingConnection.handles
                );
                return;
            }
            if (editingConnection) {
                const point = getCanvasPoint(e.clientX, e.clientY);
                const startNode = nodes.find(node => node.id === editingConnection.connection.from);
                const endNode = nodes.find(node => node.id === editingConnection.connection.to);
                if (!startNode || !endNode) return;
                const routes = editingConnection.connection.routePoints.map(route => ({
                    x: route.x,
                    y: route.y
                }));
                routes[editingConnection.routeIndex] = {
                    x: point.x,
                    y: point.y
                };
                setConnectionRoutePoints(editingConnection.connection, routes);
                updateConnectionRoute(
                    editingConnection.connection,
                    editingConnection.line,
                    editingConnection.handles
                );
                return;
            }
            if (pendingConnection) {
                const point = getCanvasPoint(e.clientX, e.clientY);
                const startNode = nodes.find(node => node.id === pendingConnection.from);
                const start = getNodeCenter(startNode);
                const route = { x: (start.x + point.x) / 2, y: (start.y + point.y) / 2 };
                pendingConnection.line.setAttribute('d', getSimpleConnectionPath(start, point, route));
                return;
            }
            if (pendingRoom) {
                updatePendingRoom(e.clientX, e.clientY);
                return;
            }
            if (resizingRoom) {
                resizeRoom(e);
                return;
            }
            if (movingRoom) {
                moveRoom(e);
                return;
            }
            if (!draggedNode) return;
            if (!draggedNodeMoved) {
                const deltaX = e.clientX - draggedNodeStart.x;
                const deltaY = e.clientY - draggedNodeStart.y;
                if (Math.hypot(deltaX, deltaY) < 3) return;
                draggedNodeMoved = true;
            }
            e.preventDefault();
            const point = getCanvasPoint(e.clientX, e.clientY);
            const newX = point.x - offsetX;
            const newY = point.y - offsetY;
            if (draggedNode.type === 'Door') {
                const width = draggedNode.width || 120;
                const height = draggedNode.height || 80;
                const center = { x: newX + width / 2, y: newY + height / 2 };
                if (!snapDoorNodeToNearestWall(draggedNode, center)) {
                    if (snapToGridEnabled) {
                        center.x = Math.round(center.x / GRID_SIZE) * GRID_SIZE;
                        center.y = Math.round(center.y / GRID_SIZE) * GRID_SIZE;
                    }
                    draggedNode.x = center.x - width / 2;
                    draggedNode.y = center.y - height / 2;
                }
            } else {
                const position = getSnappedNodePosition(draggedNode, newX, newY);
                draggedNode.x = position.x;
                draggedNode.y = position.y;
            }
            ensureCanvasContainsDiagram(250);
            renderAll();
            if (draggedNode.type !== 'Door') renderAlignmentGuides(draggedNode);
        };

        window.onmouseup = (e) => {
            pendingRoomLabelDrag = null;
            if (marqueeSelection) {
                finishMarqueeSelection(e.clientX, e.clientY);
                return;
            }
            if (groupMove) {
                const didMove = groupMove.moved;
                groupMove = null;
                if (didMove) {
                    saveCurrentFloor();
                    renderAll();
                }
                return;
            }
            if (movingWall) {
                movingWall = null;
                saveCurrentFloor();
                renderAll();
            }
            if (movingWallEndpoint) {
                movingWallEndpoint = null;
                activeWallSnapPoint = null;
                saveCurrentFloor();
                renderAll();
                return;
            }
            if (movingAnnotation) {
                movingAnnotation = null;
                saveCurrentFloor();
                renderAll();
            }
            if (underlayDrag) {
                underlayDrag = null;
                saveCurrentFloor();
            }
            if (canvasPanning) {
                canvasPanning = null;
                canvasArea.classList.remove('panning');
            }
            if (pdfAreaSelectionStart) {
                finishPdfAreaSelection(e.clientX, e.clientY);
                return;
            }
            pendingRouteEdit = null;
            if (editingConnection) {
                editingConnection = null;
                renderAll();
                return;
            }
            if (pendingConnection) {
                finishConnectionDrag(e);
                return;
            }
            if (pendingRoom) {
                finishRoomDrag(e);
                return;
            }
            if (resizingRoom) {
                resizingRoom = null;
                saveCurrentFloor();
                renderAll();
                return;
            }
            if (movingRoom) {
                movingRoom = null;
                saveCurrentFloor();
                renderAll();
                return;
            }
            const shouldRenderDraggedNode = draggedNode && draggedNodeMoved;
            draggedNode = null;
            draggedNodeStart = null;
            draggedNodeMoved = false;
            if (shouldRenderDraggedNode) renderAll();
        };

        canvasArea.onmousedown = (e) => {
            if (isSpacePressed || e.button === 1) {
                startCanvasPan(e);
                return;
            }
            if (e.button !== 0) return;
            if (isDoorMode) return;
            if (!isRoomMode && !isRoomEraseMode && !isFreeWallMode && !isAnnotationMode) {
                const target = e.target;
                const isObject = target.closest && target.closest(
                    '.network-node, .room-wall, .room-area, .room-label, ' +
                    '.room-resize-handle, .text-annotation, .connection-route-handle'
                );
                if (!isObject) {
                    startMarqueeSelection(e);
                    return;
                }
            }
            if (isFreeWallMode || isDimensionMode || isAnnotationMode) return;
            if (!isRoomMode) return;
            if (e.target.closest && e.target.closest('.network-node')) return;
            startRoomDrag(e);
        };

        function startCanvasPan(event) {
            if (event.button !== 0 && event.button !== 1) return;
            event.preventDefault();
            event.stopPropagation();
            canvasPanning = {
                clientX: event.clientX,
                clientY: event.clientY,
                scrollLeft: canvasArea.scrollLeft,
                scrollTop: canvasArea.scrollTop
            };
            canvasArea.classList.add('panning');
        }

        canvasArea.addEventListener('wheel', event => {
            if (!event.ctrlKey) return;
            event.preventDefault();
            const factor = event.deltaY < 0 ? 0.1 : -0.1;
            setZoomAtPoint(zoomLevel + factor, event.clientX, event.clientY);
        }, { passive: false });

        canvasArea.addEventListener('auxclick', event => {
            if (event.button === 1) event.preventDefault();
        });

        canvasArea.addEventListener('click', event => {
            if (event.target.closest('.network-node') && !isDimensionMode) return;
            const rawPoint = getCanvasPoint(event.clientX, event.clientY);
            let point = snapCanvasPoint(rawPoint);

            if (isFreeWallMode) {
                point = getFreeWallPoint(rawPoint);
                if (freeWallPoints.length === 0) {
                    freeWallPoints.push(point);
                    freeWallPreview = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
                    freeWallPreview.setAttribute('class', 'free-wall-preview');
                    freeWallPreview.setAttribute('fill', 'none');
                    svgLayer.appendChild(freeWallPreview);
                } else {
                    freeWallPoints.push(point);
                    updateFreeWallPreview();
                }
                updateWallSnapIndicator();
                event.preventDefault();
            } else if (isDimensionMode) {
                if (!pendingDimensionPoint) {
                    pendingDimensionPoint = point;
                    dimensionPreview = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    dimensionPreview.setAttribute('class', 'dimension-line dimension-preview');
                    svgLayer.appendChild(dimensionPreview);
                } else {
                    dimensions.push({ start: pendingDimensionPoint, end: point });
                    pendingDimensionPoint = null;
                    activeWallSnapPoint = null;
                    updateWallSnapIndicator();
                    if (dimensionPreview) dimensionPreview.remove();
                    dimensionPreview = null;
                    renderAll();
                }
            } else if (isDoorMode) {
                placeDoorSymbol(rawPoint);
            } else if (isAnnotationMode) {
                const text = prompt('ระบุข้อความกำกับ', 'หมายเหตุ');
                if (text && text.trim()) {
                    annotations.push({ x: point.x, y: point.y, text: text.trim(), size: 14 });
                    selectedAnnotation = annotations[annotations.length - 1];
                    selectedRoom = null;
                    renderAll();
                }
                isAnnotationMode = false;
                document.getElementById('annotation-button').classList.remove('active-drawing-mode');
            }
        });

        canvasArea.addEventListener('dblclick', event => {
            if (!isFreeWallMode) return;
            event.preventDefault();
            if (freeWallPoints.length >= 2) {
                const first = freeWallPoints[0];
                for (let index = 1; index < freeWallPoints.length; index++) {
                    walls.push({
                        x1: freeWallPoints[index - 1].x,
                        y1: freeWallPoints[index - 1].y,
                        x2: freeWallPoints[index].x,
                        y2: freeWallPoints[index].y,
                        type: 'free'
                    });
                }
            }
            if (freeWallPreview) freeWallPreview.remove();
            freeWallPreview = null;
            freeWallPoints = [];
            activeWallSnapPoint = null;
            isFreeWallMode = false;
            document.getElementById('free-wall-button').classList.remove('active-drawing-mode');
            renderAll();
        });

        function updateFreeWallPreview() {
            if (!freeWallPreview) return;
            freeWallPreview.setAttribute(
                'points',
                freeWallPoints.map(point => point.x + ',' + point.y).join(' ')
            );
        }

        function editTextAnnotation(annotation) {
            const nextText = prompt('แก้ไขข้อความ', annotation.text);
            if (nextText !== null) {
                annotation.text = nextText.trim() || annotation.text;
                renderAll();
            }
        }

        function getSelectedTextStyleTarget() {
            if (selectedAnnotation && annotations.includes(selectedAnnotation)) {
                return {
                    size: Number(selectedAnnotation.size) || 14,
                    setSize: size => { selectedAnnotation.size = size; }
                };
            }
            if (selectedRoom && rooms.includes(selectedRoom)) {
                return {
                    size: Number(selectedRoom.fontSize) || 16,
                    setSize: size => { selectedRoom.fontSize = size; }
                };
            }
            return null;
        }

        function syncTextStyleToolbar() {
            const toolbar = document.getElementById('text-style-toolbar');
            const input = document.getElementById('text-font-size');
            if (!toolbar || !input) return;
            const target = getSelectedTextStyleTarget();
            toolbar.hidden = !target;
            if (target) input.value = String(target.size);
        }

        function setSelectedTextFontSize(value) {
            const target = getSelectedTextStyleTarget();
            if (!target) return;
            const requestedSize = Number(value);
            if (!Number.isFinite(requestedSize)) {
                syncTextStyleToolbar();
                return;
            }
            target.setSize(Math.max(8, Math.min(72, requestedSize)));
            renderAll();
        }

        function adjustSelectedTextFontSize(delta) {
            const target = getSelectedTextStyleTarget();
            if (!target) return;
            setSelectedTextFontSize(target.size + delta);
        }

        function getCanvasPoint(clientX, clientY) {
            const rect = canvasArea.getBoundingClientRect();
            return {
                x: (clientX - rect.left + canvasArea.scrollLeft) / zoomLevel,
                y: (clientY - rect.top + canvasArea.scrollTop) / zoomLevel
            };
        }

        function startMarqueeSelection(event) {
            event.preventDefault();
            event.stopPropagation();
            const start = getCanvasPoint(event.clientX, event.clientY);
            const rectangle = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
            rectangle.setAttribute('class', 'marquee-selection-box');
            rectangle.setAttribute('x', start.x);
            rectangle.setAttribute('y', start.y);
            rectangle.setAttribute('width', 0);
            rectangle.setAttribute('height', 0);
            svgLayer.appendChild(rectangle);
            marqueeSelection = {
                start,
                rectangle,
                startClientX: event.clientX,
                startClientY: event.clientY
            };
        }

        function updateMarqueeSelection(clientX, clientY) {
            if (!marqueeSelection) return;
            const point = getCanvasPoint(clientX, clientY);
            const left = Math.min(marqueeSelection.start.x, point.x);
            const top = Math.min(marqueeSelection.start.y, point.y);
            marqueeSelection.rectangle.setAttribute('x', left);
            marqueeSelection.rectangle.setAttribute('y', top);
            marqueeSelection.rectangle.setAttribute('width', Math.abs(point.x - marqueeSelection.start.x));
            marqueeSelection.rectangle.setAttribute('height', Math.abs(point.y - marqueeSelection.start.y));
        }

        function boxesIntersect(first, second) {
            return first.left <= second.right && first.right >= second.left &&
                first.top <= second.bottom && first.bottom >= second.top;
        }

        function finishMarqueeSelection(clientX, clientY) {
            const state = marqueeSelection;
            if (!state) return;
            updateMarqueeSelection(clientX, clientY);
            state.rectangle.remove();
            marqueeSelection = null;
            const moved = Math.hypot(
                clientX - state.startClientX,
                clientY - state.startClientY
            ) >= 4;
            if (!moved) {
                marqueeSelected = [];
                selectedWall = null;
                selectedNodeId = null;
                selectedAnnotation = null;
                renderAll();
                return;
            }

            const end = getCanvasPoint(clientX, clientY);
            const area = {
                left: Math.min(state.start.x, end.x),
                right: Math.max(state.start.x, end.x),
                top: Math.min(state.start.y, end.y),
                bottom: Math.max(state.start.y, end.y)
            };
            const selected = [];
            nodes.forEach(node => {
                const width = node.width || 120;
                const height = node.height || 80;
                if (boxesIntersect(area, {
                    left: node.x,
                    right: node.x + width,
                    top: node.y,
                    bottom: node.y + height
                })) selected.push({ type: 'node', value: node });
            });
            walls.forEach(wall => {
                if (boxesIntersect(area, {
                    left: Math.min(wall.x1, wall.x2) - 5,
                    right: Math.max(wall.x1, wall.x2) + 5,
                    top: Math.min(wall.y1, wall.y2) - 5,
                    bottom: Math.max(wall.y1, wall.y2) + 5
                })) selected.push({ type: 'wall', value: wall });
            });
            rooms.forEach(room => {
                const bounds = getRoomBounds(room);
                if (boxesIntersect(area, {
                    left: bounds.minX,
                    right: bounds.maxX,
                    top: bounds.minY,
                    bottom: bounds.maxY
                })) selected.push({ type: 'room', value: room });
            });
            annotations.forEach((annotation, index) => {
                const element = svgLayer.querySelector(
                    '.text-annotation[data-annotation-index="' + index + '"]'
                );
                const bounds = element ? element.getBBox() : {
                    x: annotation.x,
                    y: annotation.y - (annotation.size || 14),
                    width: String(annotation.text || '').length * (annotation.size || 14) * 0.65,
                    height: annotation.size || 14
                };
                if (boxesIntersect(area, {
                    left: bounds.x,
                    right: bounds.x + bounds.width,
                    top: bounds.y,
                    bottom: bounds.y + bounds.height
                })) selected.push({ type: 'annotation', value: annotation });
            });
            marqueeSelected = selected;
            const wallSelection = selected.find(item => item.type === 'wall');
            const nodeSelection = selected.find(item => item.type === 'node');
            selectedWall = wallSelection ? wallSelection.value : null;
            selectedNodeId = nodeSelection ? nodeSelection.value.id : null;
            const roomSelection = selected.length === 1
                ? selected.find(item => item.type === 'room')
                : null;
            selectedRoom = roomSelection ? roomSelection.value : null;
            const annotationSelection = selected.find(item => item.type === 'annotation');
            selectedAnnotation = annotationSelection ? annotationSelection.value : null;
            renderAll();
        }

        function startGroupMove(event) {
            const start = getCanvasPoint(event.clientX, event.clientY);
            const selectedRooms = marqueeSelected
                .filter(item => item.type === 'room')
                .map(item => item.value);
            const items = [];
            const attachedWalls = new Set();
            selectedRooms.forEach(room => {
                walls.forEach(wall => {
                    if (roomUsesWall(room, wall)) attachedWalls.add(wall);
                });
            });
            marqueeSelected.forEach(entry => {
                if (entry.type === 'wall' && attachedWalls.has(entry.value)) return;
                if (entry.type === 'node') {
                    items.push({ type: 'node', value: entry.value, x: entry.value.x, y: entry.value.y });
                } else if (entry.type === 'wall') {
                    items.push({ type: 'wall', value: entry.value, x1: entry.value.x1, y1: entry.value.y1, x2: entry.value.x2, y2: entry.value.y2 });
                } else if (entry.type === 'annotation') {
                    items.push({ type: 'annotation', value: entry.value, x: entry.value.x, y: entry.value.y });
                } else if (entry.type === 'room') {
                    items.push({
                        type: 'room',
                        value: entry.value,
                        points: entry.value.points.map(point => ({ x: point.x, y: point.y }))
                    });
                }
            });
            attachedWalls.forEach(wall => {
                items.push({ type: 'wall', value: wall, x1: wall.x1, y1: wall.y1, x2: wall.x2, y2: wall.y2 });
            });
            const selectedNodeIds = new Set(
                items.filter(item => item.type === 'node').map(item => item.value.id)
            );
            connections.forEach(connection => {
                if (selectedNodeIds.has(connection.from) && selectedNodeIds.has(connection.to) &&
                    Array.isArray(connection.routePoints)) {
                    items.push({
                        type: 'connection-route',
                        value: connection,
                        points: connection.routePoints.map(point => ({ x: point.x, y: point.y }))
                    });
                }
            });
            if (!items.length) return;
            groupMove = {
                start,
                items,
                startClientX: event.clientX,
                startClientY: event.clientY,
                moved: false
            };
        }

        function moveSelectedGroup(clientX, clientY) {
            if (!groupMove) return;
            const point = getCanvasPoint(clientX, clientY);
            let dx = point.x - groupMove.start.x;
            let dy = point.y - groupMove.start.y;
            if (snapToGridEnabled) {
                dx = Math.round(dx / GRID_SIZE) * GRID_SIZE;
                dy = Math.round(dy / GRID_SIZE) * GRID_SIZE;
            }
            groupMove.items.forEach(item => {
                if (item.type === 'node') {
                    item.value.x = Math.max(0, Math.round((item.x + dx) / GRID_SIZE) * GRID_SIZE);
                    item.value.y = Math.max(0, Math.round((item.y + dy) / GRID_SIZE) * GRID_SIZE);
                } else if (item.type === 'annotation') {
                    item.value.x = item.x + dx;
                    item.value.y = item.y + dy;
                } else if (item.type === 'wall') {
                    item.value.x1 = item.x1 + dx;
                    item.value.y1 = item.y1 + dy;
                    item.value.x2 = item.x2 + dx;
                    item.value.y2 = item.y2 + dy;
                } else if (item.type === 'room') {
                    item.value.points = item.points.map(original => ({
                        x: original.x + dx,
                        y: original.y + dy
                    }));
                } else if (item.type === 'connection-route') {
                    item.value.routePoints = item.points.map(original => ({
                        x: original.x + dx,
                        y: original.y + dy
                    }));
                }
            });
            groupMove.items
                .filter(item => item.type === 'node' && item.value.type === 'Door')
                .forEach(item => snapDoorNodeToNearestWall(item.value, getNodeCenter(item.value)));
            ensureCanvasContainsDiagram(250);
            renderAll();
        }

        function getPdfAreaPoint(clientX, clientY) {
            const point = getCanvasPoint(clientX, clientY);
            return {
                x: Math.max(0, Math.min(getCurrentCanvasWidth(), point.x)),
                y: Math.max(0, Math.min(getCurrentCanvasHeight(), point.y))
            };
        }

        function startPdfAreaSelection(event) {
            if (!isPdfAreaSelectionMode || event.button !== 0) return;
            event.preventDefault();
            event.stopPropagation();
            pdfAreaSelectionStart = getPdfAreaPoint(event.clientX, event.clientY);
            updatePdfAreaRectangle(event.clientX, event.clientY);
        }

        function updatePdfAreaRectangle(clientX, clientY) {
            if (!pdfAreaSelectionStart) return;
            const end = getPdfAreaPoint(clientX, clientY);
            const left = Math.min(pdfAreaSelectionStart.x, end.x);
            const top = Math.min(pdfAreaSelectionStart.y, end.y);
            pdfAreaRectangle.style.left = left + 'px';
            pdfAreaRectangle.style.top = top + 'px';
            pdfAreaRectangle.style.width = Math.abs(end.x - pdfAreaSelectionStart.x) + 'px';
            pdfAreaRectangle.style.height = Math.abs(end.y - pdfAreaSelectionStart.y) + 'px';
            pdfAreaRectangle.classList.add('visible');
        }

        function finishPdfAreaSelection(clientX, clientY) {
            const start = pdfAreaSelectionStart;
            if (!start) return;
            const end = getPdfAreaPoint(clientX, clientY);
            const area = {
                minX: Math.min(start.x, end.x),
                minY: Math.min(start.y, end.y),
                maxX: Math.max(start.x, end.x),
                maxY: Math.max(start.y, end.y)
            };
            pdfAreaSelectionStart = null;
            isPdfAreaSelectionMode = false;
            pdfAreaOverlay.classList.remove('selecting');

            if (area.maxX - area.minX < 30 || area.maxY - area.minY < 30) {
                selectedPdfArea = null;
                pdfAreaOverlay.classList.remove('active');
                pdfAreaRectangle.classList.remove('visible');
                updatePdfAreaControls();
                document.getElementById('pdf-area-status').textContent =
                    'กรอบเล็กเกินไป ลองลากเลือกพื้นที่ใหม่';
                return;
            }

            selectedPdfArea = area;
            pdfAreaOverlay.classList.add('active');
            pdfAreaRectangle.style.left = area.minX + 'px';
            pdfAreaRectangle.style.top = area.minY + 'px';
            pdfAreaRectangle.style.width = (area.maxX - area.minX) + 'px';
            pdfAreaRectangle.style.height = (area.maxY - area.minY) + 'px';
            pdfAreaRectangle.classList.add('visible');
            updatePdfAreaControls();
        }

        function startConnectionRouteDrag(e, connection, line, geometry) {
            if (e.button !== 0 || isRoomMode || isRoomEraseMode) return;
            const point = getCanvasPoint(e.clientX, e.clientY);
            const projection = projectPointOntoConnection(geometry.points, point);
            if (projection.distance > 20) return;
            e.stopPropagation();
            pendingRouteEdit = {
                connection: connection,
                line: line,
                geometry: geometry,
                projection: projection
            };
        }

        function startConnectionDrag(e, node) {
            e.preventDefault();
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            line.setAttribute('class', 'connection-line cable-' + selectedCableType + ' connection-preview');
            const start = getNodeCenter(node);
            const point = getCanvasPoint(e.clientX, e.clientY);
            const route = { x: (start.x + point.x) / 2, y: (start.y + point.y) / 2 };
            line.setAttribute('d', getSimpleConnectionPath(start, point, route));
            svgLayer.appendChild(line);
            pendingConnection = { from: node.id, type: selectedCableType, line: line };
        }

        function startRoomDrag(e) {
            e.preventDefault();
            const start = getCanvasPoint(e.clientX, e.clientY);
            const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
            rect.setAttribute('class', 'room-drawing-preview');
            rect.setAttribute('x', start.x);
            rect.setAttribute('y', start.y);
            rect.setAttribute('width', 0);
            rect.setAttribute('height', 0);
            svgLayer.appendChild(rect);
            pendingRoom = { start: start, rect: rect };
        }

        function updatePendingRoom(clientX, clientY) {
            const point = getCanvasPoint(clientX, clientY);
            const x = Math.min(pendingRoom.start.x, point.x);
            const y = Math.min(pendingRoom.start.y, point.y);
            pendingRoom.rect.setAttribute('x', x);
            pendingRoom.rect.setAttribute('y', y);
            pendingRoom.rect.setAttribute('width', Math.abs(point.x - pendingRoom.start.x));
            pendingRoom.rect.setAttribute('height', Math.abs(point.y - pendingRoom.start.y));
        }

        function finishRoomDrag(e) {
            const pending = pendingRoom;
            updatePendingRoom(e.clientX, e.clientY);
            pendingRoom = null;
            pending.rect.remove();

            const end = getCanvasPoint(e.clientX, e.clientY);
            const minX = Math.min(pending.start.x, end.x);
            const minY = Math.min(pending.start.y, end.y);
            const maxX = Math.max(pending.start.x, end.x);
            const maxY = Math.max(pending.start.y, end.y);
            if (maxX - minX < 20 || maxY - minY < 20) {
                return;
            }

            const points = [
                { x: minX, y: minY },
                { x: maxX, y: minY },
                { x: maxX, y: maxY },
                { x: minX, y: maxY }
            ];
            const room = {
                id: 'room_' + Date.now(),
                name: 'ห้อง ' + (rooms.length + 1),
                fontSize: 16,
                points: points
            };
            rooms.push(room);
            selectedRoom = room;
            selectedAnnotation = null;
            selectedDimension = null;
            selectedWall = null;
            selectedNodeId = null;
            points.forEach((point, index) => {
                const next = points[(index + 1) % points.length];
                const duplicate = walls.some(wall =>
                    (samePoint({ x: wall.x1, y: wall.y1 }, point) && samePoint({ x: wall.x2, y: wall.y2 }, next)) ||
                    (samePoint({ x: wall.x1, y: wall.y1 }, next) && samePoint({ x: wall.x2, y: wall.y2 }, point))
                );
                if (!duplicate) {
                    walls.push({ x1: point.x, y1: point.y, x2: next.x, y2: next.y });
                }
            });
            ensureCanvasContainsDiagram(250);
            renderAll();
            beginRoomNameEdit(room);
        }

        function startConnectionRouteEdit(e, connection, line, handles, routeIndex, geometry) {
            if (e.button !== 0 || isRoomMode || isRoomEraseMode) return;
            e.preventDefault();
            e.stopPropagation();
            setConnectionRoutePoints(connection, geometry.routes);
            editingConnection = {
                connection: connection,
                line: line,
                handles: handles,
                routeIndex: routeIndex
            };
        }

        function resizeRoom(e) {
            const state = resizingRoom;
            const boundsWidth = state.bounds.maxX - state.bounds.minX;
            const boundsHeight = state.bounds.maxY - state.bounds.minY;
            const originalWidth = Math.max(1, boundsWidth);
            const originalHeight = Math.max(1, boundsHeight);
            const width = Math.max(40, boundsWidth + (e.clientX - state.startX) / zoomLevel);
            const height = Math.max(40, boundsHeight + (e.clientY - state.startY) / zoomLevel);
            const scaleX = width / originalWidth;
            const scaleY = height / originalHeight;
            const pointKey = point => point.x + ',' + point.y;
            const transformed = new Map();

            state.startPoints.forEach(point => {
                transformed.set(pointKey(point), {
                    x: Math.round(state.bounds.minX + (point.x - state.bounds.minX) * scaleX),
                    y: Math.round(state.bounds.minY + (point.y - state.bounds.minY) * scaleY)
                });
            });

            rooms = state.startRooms.map(room => ({
                ...room,
                points: room.points.map(point => transformed.get(pointKey(point)) || point)
            }));
            walls = state.startWalls.map(wall => {
                const first = transformed.get(pointKey({ x: wall.x1, y: wall.y1 }));
                const second = transformed.get(pointKey({ x: wall.x2, y: wall.y2 }));
                return {
                    ...wall,
                    x1: first ? first.x : wall.x1,
                    y1: first ? first.y : wall.y1,
                    x2: second ? second.x : wall.x2,
                    y2: second ? second.y : wall.y2
                };
            });
            ensureCanvasContainsDiagram(250);
            renderAll();
        }

        function moveRoom(e) {
            const state = movingRoom;
            const point = getCanvasPoint(e.clientX, e.clientY);
            const deltaX = point.x - state.start.x;
            const deltaY = point.y - state.start.y;
            const originalRoom = state.startRooms.find(room => room.id === state.roomId);
            if (!originalRoom) return;

            rooms = state.startRooms.map(room => room.id === state.roomId
                ? {
                    ...room,
                    points: room.points.map(item => ({
                        x: item.x + deltaX,
                        y: item.y + deltaY
                    }))
                }
                : room
            );

            const boundaryIndexes = state.boundaryWallIndexes;
            walls = state.startWalls.filter((wall, index) =>
                !boundaryIndexes.includes(index) ||
                state.startRooms.some(room =>
                    room.id !== state.roomId && roomUsesWall(room, wall)
                )
            );
            boundaryIndexes.forEach(index => {
                const wall = state.startWalls[index];
                const movedWall = {
                    x1: wall.x1 + deltaX,
                    y1: wall.y1 + deltaY,
                    x2: wall.x2 + deltaX,
                    y2: wall.y2 + deltaY
                };
                const duplicate = walls.some(existing =>
                    (samePoint({ x: existing.x1, y: existing.y1 }, { x: movedWall.x1, y: movedWall.y1 }) &&
                        samePoint({ x: existing.x2, y: existing.y2 }, { x: movedWall.x2, y: movedWall.y2 })) ||
                    (samePoint({ x: existing.x1, y: existing.y1 }, { x: movedWall.x2, y: movedWall.y2 }) &&
                        samePoint({ x: existing.x2, y: existing.y2 }, { x: movedWall.x1, y: movedWall.y1 }))
                );
                if (!duplicate) walls.push(movedWall);
            });
            state.attachedDoors.forEach(item => {
                item.door.x = item.x + deltaX;
                item.door.y = item.y + deltaY;
            });
            ensureCanvasContainsDiagram(250);
            updateMovingRoomElements(state, deltaX, deltaY);
        }

        function updateMovingRoomElements(state, deltaX, deltaY) {
            const room = rooms.find(item => item.id === state.roomId);
            if (!room) return;

            const polygon = Array.from(svgLayer.querySelectorAll('.room-area'))
                .find(element => element.dataset.roomId === String(room.id));
            if (polygon) {
                polygon.setAttribute(
                    'points',
                    room.points.map(point => point.x + ',' + point.y).join(' ')
                );
            }

            const bounds = getRoomBounds(room);
            const label = Array.from(svgLayer.querySelectorAll('.room-label'))
                .find(element => element.dataset.roomId === String(room.id));
            if (label) {
                label.setAttribute('x', bounds.minX + 8);
                label.setAttribute('y', bounds.minY + 18);
                const labelBox = label.getBBox();
                const editButton = Array.from(
                    diagramContent.querySelectorAll('.room-label-edit-button')
                ).find(element => element.dataset.roomId === String(room.id));
                if (editButton) {
                    editButton.style.left = (labelBox.x + labelBox.width + 4) + 'px';
                    editButton.style.top =
                        (labelBox.y + (labelBox.height - 18) / 2) + 'px';
                }
            }

            const resizeHandle = Array.from(svgLayer.querySelectorAll('.room-resize-handle'))
                .find(element => element.dataset.roomId === String(room.id));
            if (resizeHandle) {
                resizeHandle.setAttribute('x', bounds.maxX - 7);
                resizeHandle.setAttribute('y', bounds.maxY - 7);
            }

            state.wallSegments.forEach(segment => {
                segment.element.setAttribute('x1', segment.x1 + deltaX);
                segment.element.setAttribute('y1', segment.y1 + deltaY);
                segment.element.setAttribute('x2', segment.x2 + deltaX);
                segment.element.setAttribute('y2', segment.y2 + deltaY);
            });

            state.attachedDoors.forEach(item => {
                if (!item.element) return;
                const width = item.door.width || 120;
                const height = item.door.height || 80;
                item.element.style.left =
                    (item.door.x + (width - 90) / 2) + 'px';
                item.element.style.top =
                    (item.door.y + (height - 90) / 2) + 'px';
            });
        }

        function roomUsesWall(room, wall) {
            return room.points.some((point, index) => {
                const next = room.points[(index + 1) % room.points.length];
                return (samePoint(point, { x: wall.x1, y: wall.y1 }) && samePoint(next, { x: wall.x2, y: wall.y2 })) ||
                    (samePoint(point, { x: wall.x2, y: wall.y2 }) && samePoint(next, { x: wall.x1, y: wall.y1 }));
            });
        }

        function eraseRoom(roomId) {
            const room = rooms.find(item => item.id === roomId);
            if (!room) return;
            const remainingRooms = rooms.filter(item => item.id !== roomId);
            walls = walls.filter(wall =>
                !roomUsesWall(room, wall) || remainingRooms.some(item => roomUsesWall(item, wall))
            );
            rooms = remainingRooms;
            if (selectedRoom === room) selectedRoom = null;
            renderAll();
        }

        function beginRoomNameEdit(room) {
            if (roomNameEditor) finishRoomNameEdit(true);
            if (isAnnotationMode) {
                isAnnotationMode = false;
                document.getElementById('annotation-button')
                    .classList.remove('active-drawing-mode');
            }
            const label = Array.from(svgLayer.querySelectorAll('.room-label'))
                .find(element => element.dataset.roomId === String(room.id));
            if (!label) return;

            const labelBounds = label.getBBox();
            const input = document.createElement('input');
            input.type = 'text';
            input.className = 'room-name-editor';
            input.value = room.name || label.textContent;
            input.autocomplete = 'off';
            input.setAttribute('aria-label', 'แก้ไขชื่อห้อง');
            input.style.fontSize = getComputedStyle(label).fontSize;
            input.style.left = labelBounds.x + 'px';
            input.style.top = (labelBounds.y - 3) + 'px';
            input.style.height = Math.max(22, labelBounds.height + 6) + 'px';

            const editor = { room, label, input };
            roomNameEditor = editor;
            label.style.visibility = 'hidden';
            const editButton = Array.from(
                diagramContent.querySelectorAll('.room-label-edit-button')
            ).find(element => element.dataset.roomId === String(room.id));
            if (editButton) editButton.classList.remove('visible');

            const measureCanvas = document.createElement('canvas');
            const measureContext = measureCanvas.getContext('2d');
            const resizeInput = () => {
                const text = input.value || ' ';
                let measuredWidth = labelBounds.width;
                if (measureContext) {
                    measureContext.font = getComputedStyle(label).font;
                    measuredWidth = measureContext.measureText(text).width;
                }
                input.style.width = Math.max(80, labelBounds.width + 16, measuredWidth + 20) + 'px';
            };
            resizeInput();
            input.addEventListener('input', resizeInput);
            input.addEventListener('keydown', event => {
                event.stopPropagation();
                if (event.key === 'Enter') {
                    event.preventDefault();
                    finishRoomNameEdit(true);
                } else if (event.key === 'Escape') {
                    event.preventDefault();
                    finishRoomNameEdit(false);
                }
            });
            input.addEventListener('blur', () => finishRoomNameEdit(true));
            diagramContent.appendChild(input);
            input.focus();
            input.select();
        }

        function finishRoomNameEdit(commit) {
            const editor = roomNameEditor;
            if (!editor) return;
            roomNameEditor = null;
            const nextName = commit ? editor.input.value.trim() : '';
            editor.input.remove();
            if (editor.label.isConnected) editor.label.style.visibility = '';
            if (!nextName || nextName === editor.room.name) return;

            editor.room.name = nextName;
            saveCurrentFloor();
            renderAll();
        }

        function samePoint(first, second) {
            return first.x === second.x && first.y === second.y;
        }

        function findNearestWallSnap(point, excludedWalls, additionalPoints) {
            let nearest = null;
            const consider = candidate => {
                const distance = Math.hypot(point.x - candidate.x, point.y - candidate.y);
                if (!nearest || distance < nearest.distance) {
                    nearest = { point: { x: candidate.x, y: candidate.y }, distance };
                }
            };
            walls.forEach(wall => {
                if (excludedWalls && excludedWalls.has(wall)) return;
                const start = { x: wall.x1, y: wall.y1 };
                const end = { x: wall.x2, y: wall.y2 };
                consider(start);
                consider(end);
                const deltaX = end.x - start.x;
                const deltaY = end.y - start.y;
                const lengthSquared = deltaX * deltaX + deltaY * deltaY;
                if (!lengthSquared) return;
                const ratio = Math.max(0, Math.min(
                    1,
                    ((point.x - start.x) * deltaX + (point.y - start.y) * deltaY) /
                        lengthSquared
                ));
                consider({
                    x: start.x + deltaX * ratio,
                    y: start.y + deltaY * ratio
                });
            });
            (additionalPoints || []).forEach(consider);
            return nearest && nearest.distance <= WALL_SNAP_RADIUS ? nearest : null;
        }

        function getFreeWallPoint(point) {
            let candidate = snapCanvasPoint(point);
            if (freeWallPoints.length) {
                candidate = orthogonalizeWallPoint(
                    freeWallPoints[freeWallPoints.length - 1],
                    candidate
                );
            }
            const snap = findNearestWallSnap(candidate, null, freeWallPoints);
            activeWallSnapPoint = snap ? snap.point : null;
            return snap ? snap.point : candidate;
        }

        function updateWallEndpointPosition(state, point) {
            state.wallEndpoints.forEach(reference => {
                if (reference.endpoint === 'start') {
                    reference.wall.x1 = point.x;
                    reference.wall.y1 = point.y;
                } else {
                    reference.wall.x2 = point.x;
                    reference.wall.y2 = point.y;
                }
            });
            state.roomPoints.forEach(reference => {
                reference.room.points[reference.index].x = point.x;
                reference.room.points[reference.index].y = point.y;
            });
            state.attachedDoors.forEach(item => {
                const projection = findNearestWallProjection(getNodeCenter(item.door));
                if (!projection || projection.wall !== item.wall) return;
                const width = item.door.width || 120;
                const height = item.door.height || 80;
                item.door.x = projection.point.x - width / 2;
                item.door.y = projection.point.y - height / 2;
                item.door.rotation = projection.angle;
                item.door.wallSnapped = true;
            });
        }

        function finishConnectionDrag(e) {
            const pending = pendingConnection;
            pendingConnection = null;
            pending.line.remove();

            const target = document.elementFromPoint(e.clientX, e.clientY);
            const targetNode = target && target.closest('.network-node');
            const targetId = targetNode && targetNode.dataset.id;
            if (!targetId || targetId === pending.from) return;

            const exists = connections.some(c =>
                (c.from === pending.from && c.to === targetId) ||
                (c.from === targetId && c.to === pending.from)
            );
            if (!exists) {
                const source = nodes.find(node => node.id === pending.from);
                const targetNode = nodes.find(node => node.id === targetId);
                if (!source || !targetNode) return;
                const usesBottomRouting = selectedCableRoutingMode === 'bottom';
                const connection = {
                    from: pending.from,
                    to: targetId,
                    type: pending.type,
                    fromSide: usesBottomRouting ? 'bottom' : 'auto',
                    toSide: usesBottomRouting ? 'bottom' : 'auto'
                };
                if (usesBottomRouting) {
                    connection.routePoints = [getBottomConnectionRoutePoint(source, targetNode)];
                }

                if (isBranchCableMode) {
                    const targetType = targetNode;
                    if (!targetType) return;
                    const colorClass = getConnectionColorClass(connection, source, targetType);
                    const branchAnchorId = getConnectionBranchAnchorId(source, targetType);
                    if (activeBranchAnchorId !== branchAnchorId ||
                        activeBranchCableType !== pending.type ||
                        activeBranchColorClass !== colorClass) {
                        activeBranchBusId = 'bus_' + Date.now() + '_' +
                            Math.random().toString(36).slice(2, 8);
                        activeBranchAnchorId = branchAnchorId;
                        activeBranchCableType = pending.type;
                        activeBranchColorClass = colorClass;
                    }
                    connection.busId = activeBranchBusId;
                    connection.busAnchorId = branchAnchorId;
                    connection.busAnchorSide = branchAnchorId === source.id ? 'from' : 'to';

                    const existingBusConnection = connections.find(item =>
                        item.busId === activeBranchBusId
                    );
                    if (existingBusConnection) {
                        const existingSource = nodes.find(node => node.id === existingBusConnection.from);
                        const existingTarget = nodes.find(node => node.id === existingBusConnection.to);
                        if (existingSource && existingTarget) {
                            connection.busAnchorPortSide =
                                existingBusConnection.busAnchorPortSide;
                            connection.routePoints = getConnectionRoutePoints(
                                existingBusConnection,
                                getNodeCenter(existingSource),
                                getNodeCenter(existingTarget)
                            ).map(point => ({ x: point.x, y: point.y }));
                        }
                    }
                }

                connections.push(connection);
                if (connection.busId && !Array.isArray(connection.routePoints)) {
                    const target = nodes.find(node => node.id === targetId);
                    const geometry = getConnectionGeometry(
                        connection,
                        source,
                        target,
                        getOccupiedCableObstacles(connection)
                    );
                    connection.busAnchorPortSide = connection.busAnchorSide === 'to'
                        ? geometry.targetPortSide
                        : geometry.sourcePortSide;
                    const routePoint = getConnectionBranchRoutePoint(
                        geometry,
                        connection.busAnchorSide
                    );
                    connection.routePoints = [{ x: routePoint.x, y: routePoint.y }];
                }
                renderAll();
            }
        }

        function toggleBranchCableMode() {
            if (isPdfAreaSelectionMode) cancelPdfAreaSelectionMode();
            isBranchCableMode = !isBranchCableMode;
            activeBranchBusId = null;
            activeBranchAnchorId = null;
            activeBranchColorClass = null;
            activeBranchCableType = null;
            const button = document.getElementById('branch-cable-button');
            button.classList.toggle('active-branch-mode', isBranchCableMode);
            button.setAttribute('aria-pressed', String(isBranchCableMode));
            document.getElementById('branch-cable-status').textContent =
                isBranchCableMode ? 'เปิด' : 'ปิด';
        }

        function toggleRoomMode() {
            isRoomMode = !isRoomMode;
            if (isRoomMode) {
                resetBlueprintDrawingTools();
                clearPdfAreaSelection();
                isRoomEraseMode = false;
                clearCableTypeSelection();
                document.getElementById('btn-room-erase-mode').classList.remove('active-erase-mode');
                document.getElementById('room-erase-status').innerText = 'ปิด';
            }
            if (!isRoomMode && pendingRoom) {
                pendingRoom.rect.remove();
                pendingRoom = null;
            }
            if (!isRoomMode) canvasArea.classList.remove('architectural-drawing');
            document.getElementById('btn-room-mode').classList.toggle('active-room-mode', isRoomMode);
            document.getElementById('room-status').innerText = isRoomMode ? 'เปิด (ลากกรอบ)' : 'ปิด';
            renderAll();
        }

        function resetBlueprintDrawingTools() {
            isFreeWallMode = false;
            isDimensionMode = false;
            isDoorMode = false;
            isAnnotationMode = false;
            selectedRoom = null;
            selectedAnnotation = null;
            selectedDimension = null;
            syncTextStyleToolbar();
            canvasArea.classList.remove('architectural-drawing');
            freeWallPoints = [];
            if (freeWallPreview) freeWallPreview.remove();
            if (dimensionPreview) dimensionPreview.remove();
            freeWallPreview = null;
            dimensionPreview = null;
            pendingDimensionPoint = null;
            ['free-wall-button', 'dimension-button', 'annotation-button', 'door-button'].forEach(id => {
                const button = document.getElementById(id);
                if (button) {
                    button.classList.remove('active-drawing-mode');
                    if (id === 'door-button') button.setAttribute('aria-pressed', 'false');
                }
            });
        }

        function toggleFreeWallMode() {
            resetBlueprintDrawingTools();
            isFreeWallMode = true;
            activateArchitecturalDrawingMode();
            document.getElementById('free-wall-button').classList.add('active-drawing-mode');
            document.getElementById('room-status').innerText = 'วาดผนัง (ดับเบิลคลิกจบ)';
            renderAll();
        }

        function toggleDimensionMode() {
            resetBlueprintDrawingTools();
            isDimensionMode = true;
            activateArchitecturalDrawingMode();
            document.getElementById('dimension-button').classList.add('active-drawing-mode');
            document.getElementById('room-status').innerText = 'วัดระยะ (คลิก 2 จุด)';
            renderAll();
        }

        function toggleAnnotationMode() {
            resetBlueprintDrawingTools();
            isAnnotationMode = true;
            activateArchitecturalDrawingMode();
            document.getElementById('annotation-button').classList.add('active-drawing-mode');
            document.getElementById('room-status').innerText = 'วางข้อความ';
            renderAll();
        }

        function toggleDoorMode() {
            const shouldEnable = !isDoorMode;
            resetDrawingModes();
            if (!shouldEnable) {
                renderAll();
                return;
            }
            isDoorMode = true;
            canvasArea.classList.add('architectural-drawing');
            const button = document.getElementById('door-button');
            button.classList.add('active-drawing-mode');
            button.setAttribute('aria-pressed', 'true');
            document.getElementById('room-status').innerText = 'วางประตู';
            renderAll();
        }

        function placeDoorSymbol(point) {
            const snappedPoint = snapCanvasPoint(point);
            const door = {
                id: 'door_' + Date.now(),
                type: 'Door',
                icon: '',
                color: '#334155',
                x: snappedPoint.x - 60,
                y: snappedPoint.y - 40,
                width: 120,
                height: 80,
                rotation: 0,
                wallSnapped: false,
                asset: { name: 'ประตู', ip: '', sn: '', model: '', note: '' },
                image: ''
            };
            if (!snapDoorNodeToNearestWall(door, point)) {
                door.x = snappedPoint.x - 60;
                door.y = snappedPoint.y - 40;
            }
            nodes.push(door);
            renderAll();
        }

        function activateArchitecturalDrawingMode() {
            isRoomEraseMode = false;
            isRoomMode = true;
            isPdfAreaSelectionMode = false;
            pdfAreaSelectionStart = null;
            canvasArea.classList.add('architectural-drawing');
            clearPdfAreaSelection();
            clearCableTypeSelection();
            document.getElementById('btn-room-mode').classList.add('active-room-mode');
            document.getElementById('btn-room-erase-mode').classList.remove('active-erase-mode');
            document.getElementById('room-erase-status').innerText = 'ปิด';
        }

        function orthogonalizeWallPoint(lastPoint, point) {
            if (Math.abs(point.x - lastPoint.x) >= Math.abs(point.y - lastPoint.y)) {
                return { x: point.x, y: lastPoint.y };
            }
            return { x: lastPoint.x, y: point.y };
        }

        function startWallMove(event, wall) {
            if (event.button === 2) return;
            if (isDoorMode) return;
            if (event.button !== 0 || isRoomEraseMode) {
                if (isRoomEraseMode) eraseWall(wall);
                return;
            }
            if (!selectedCableType) {
                event.preventDefault();
                event.stopPropagation();
                selectedWall = wall;
                selectedNodeId = null;
                selectedRoom = null;
                selectedAnnotation = null;
                selectedDimension = null;
                syncTextStyleToolbar();
                if (isMarqueeSelected('wall', wall)) {
                    startGroupMove(event);
                    return;
                }
                marqueeSelected = [];
                const start = getCanvasPoint(event.clientX, event.clientY);
                movingWall = {
                    wall,
                    start,
                    original: { x1: wall.x1, y1: wall.y1, x2: wall.x2, y2: wall.y2 },
                    attachedDoors: getDoorsSnappedToWalls([wall])
                };
            }
        }

        function startAnnotationMove(event, annotation) {
            if (event.button !== 0 || isRoomEraseMode) return;
            event.preventDefault();
            event.stopPropagation();
            selectedAnnotation = annotation;
            selectedRoom = null;
            selectedDimension = null;
            if (isMarqueeSelected('annotation', annotation)) {
                startGroupMove(event);
                return;
            }
            marqueeSelected = [];
            selectedNodeId = null;
            selectedWall = null;
            syncTextStyleToolbar();
            movingAnnotation = { annotation };
        }

        function eraseWall(wall) {
            const wallIndex = walls.indexOf(wall);
            if (wallIndex < 0) return;
            walls.splice(wallIndex, 1);
            selectedWall = null;
            saveCurrentFloor();
            renderAll();
        }

        function rotateSelectedWall() {
            if (!selectedWall) return;
            const wall = selectedWall;
            const centerX = (wall.x1 + wall.x2) / 2;
            const centerY = (wall.y1 + wall.y2) / 2;
            const rotatePoint = (point) => ({
                x: snapToGridEnabled
                    ? Math.round((centerX - (point.y - centerY)) / GRID_SIZE) * GRID_SIZE
                    : centerX - (point.y - centerY),
                y: snapToGridEnabled
                    ? Math.round((centerY + (point.x - centerX)) / GRID_SIZE) * GRID_SIZE
                    : centerY + (point.x - centerX)
            });
            const start = rotatePoint({ x: wall.x1, y: wall.y1 });
            const end = rotatePoint({ x: wall.x2, y: wall.y2 });
            wall.x1 = start.x;
            wall.y1 = start.y;
            wall.x2 = end.x;
            wall.y2 = end.y;
            saveCurrentFloor();
            renderAll();
        }

        function snapCanvasPoint(point) {
            if (!snapToGridEnabled) return point;
            return {
                x: Math.round(point.x / GRID_SIZE) * GRID_SIZE,
                y: Math.round(point.y / GRID_SIZE) * GRID_SIZE
            };
        }

        function toggleRoomEraseMode() {
            if (!isRoomEraseMode) {
                resetDrawingModes();
                isRoomEraseMode = true;
                document.getElementById('room-erase-status').innerText = 'เปิด';
            } else {
                isRoomEraseMode = false;
                document.getElementById('room-erase-status').innerText = 'ปิด';
            }
            document.getElementById('btn-room-erase-mode').classList.toggle('active-erase-mode', isRoomEraseMode);
            document.getElementById('room-erase-status').innerText = isRoomEraseMode ? 'เปิด' : 'ปิด';
            renderAll();
        }

        function selectCableType(type) {
            if (isPdfAreaSelectionMode) cancelPdfAreaSelectionMode();
            const nextType = selectedCableType === type ? null : type;
            if (selectedCableType !== nextType) {
                activeBranchBusId = null;
                activeBranchAnchorId = null;
                activeBranchColorClass = null;
                activeBranchCableType = null;
            }
            selectedCableType = nextType;
            if (selectedCableType && (isRoomMode || isRoomEraseMode)) {
                isRoomMode = false;
                isRoomEraseMode = false;
                document.getElementById('btn-room-mode').classList.remove('active-room-mode');
                document.getElementById('btn-room-erase-mode').classList.remove('active-erase-mode');
                document.getElementById('room-status').innerText = 'ปิด';
                document.getElementById('room-erase-status').innerText = 'ปิด';
            }
            document.querySelectorAll('.cable-type-button').forEach(button => {
                const selected = button.dataset.cableType === selectedCableType;
                button.classList.toggle('active-cable', selected);
                button.setAttribute('aria-pressed', selected);
            });
            document.getElementById('cable-selection-status').innerText = selectedCableType
                ? 'เลือกสาย ' + (selectedCableType === 'fiber' ? 'Fiber' : 'RJ45') +
                    ' แล้ว; ' +
                    (selectedCableRoutingMode === 'bottom'
                        ? 'จะเดินจากด้านล่างอ้อมใต้พื้น; '
                        : '') +
                    'ลากจากอุปกรณ์ต้นทางไปยังปลายทาง'
                : 'ยกเลิกการเลือกสายแล้ว; ลากอุปกรณ์เพื่อย้าย';
            renderAll();
        }

        function selectCableRoutingMode(mode) {
            selectedCableRoutingMode = mode === 'bottom' ? 'bottom' : 'auto';
            document.getElementById('cable-routing-mode').value = selectedCableRoutingMode;
            const status = document.getElementById('cable-selection-status');
            if (selectedCableType) {
                status.innerText = selectedCableRoutingMode === 'bottom'
                    ? 'เลือกสายแล้ว; สายใหม่จะออกและเข้าด้านล่าง แล้วอ้อมใต้ป้ายอุปกรณ์'
                    : 'เลือกสายแล้ว; ทิศทางพอร์ตของสายใหม่จะกำหนดอัตโนมัติ';
            }
        }

        function clearCableTypeSelection() {
            selectedCableType = null;
            activeBranchBusId = null;
            activeBranchAnchorId = null;
            activeBranchColorClass = null;
            activeBranchCableType = null;
            document.querySelectorAll('.cable-type-button').forEach(button => {
                button.classList.remove('active-cable');
                button.setAttribute('aria-pressed', 'false');
            });
            document.getElementById('cable-selection-status').innerText =
                'ยังไม่ได้เลือกชนิดสาย; ลากอุปกรณ์เพื่อย้าย';
        }

        function isConnectionSide(side) {
            return ['auto', 'top', 'bottom', 'left', 'right'].includes(side);
        }

        function normalizeConnection(connection) {
            const item = connection && typeof connection === 'object' ? connection : {};
            return Object.assign({}, item, {
                fromSide: isConnectionSide(item.fromSide) ? item.fromSide : 'auto',
                toSide: isConnectionSide(item.toSide) ? item.toSide : 'auto'
            });
        }

        function normalizeDeviceNode(node) {
            const item = node && typeof node === 'object' ? node : {};
            if (item.type === 'Door') return item;

            const oldWidth = Number(item.width) > 0 ? Number(item.width) : 120;
            const oldHeight = Number(item.height) > 0 ? Number(item.height) : 80;
            const oldX = Number.isFinite(Number(item.x)) ? Number(item.x) : 0;
            const oldY = Number.isFinite(Number(item.y)) ? Number(item.y) : 0;
            const oldVisualWidth = oldWidth === NODE_WIDTH ? NODE_WIDTH : LEGACY_NODE_WIDTH;
            const oldVisualHeight = oldHeight === NODE_HEIGHT ? NODE_HEIGHT : LEGACY_NODE_HEIGHT;
            return Object.assign({}, item, {
                x: Math.max(0, Math.round(
                    (oldX + (oldWidth - oldVisualWidth) / 2) / GRID_SIZE
                ) * GRID_SIZE),
                y: Math.max(0, Math.round(
                    (oldY + (oldHeight - oldVisualHeight) / 2) / GRID_SIZE
                ) * GRID_SIZE),
                width: NODE_WIDTH,
                height: NODE_HEIGHT
            });
        }

        function normalizeFloor(floor, index) {
            return {
                id: floor.id || ('floor_' + (index + 1)),
                name: floor.name || ('ชั้น ' + (index + 1)),
                nodes: Array.isArray(floor.nodes) ? floor.nodes.map(normalizeDeviceNode) : [],
                connections: Array.isArray(floor.connections)
                    ? floor.connections.map(normalizeConnection)
                    : [],
                walls: Array.isArray(floor.walls) ? floor.walls : [],
                rooms: Array.isArray(floor.rooms) ? floor.rooms : [],
                annotations: Array.isArray(floor.annotations) ? floor.annotations : [],
                dimensions: Array.isArray(floor.dimensions) ? floor.dimensions : [],
                canvasWidth: Number.isFinite(Number(floor.canvasWidth)) &&
                    Number(floor.canvasWidth) > 0
                    ? Number(floor.canvasWidth)
                    : CANVAS_WIDTH,
                canvasHeight: Number.isFinite(Number(floor.canvasHeight)) &&
                    Number(floor.canvasHeight) > 0
                    ? Number(floor.canvasHeight)
                    : CANVAS_HEIGHT,
                underlay: {
                    url: floor.underlay && floor.underlay.url || '',
                    dataUrl: floor.underlay && floor.underlay.dataUrl || '',
                    name: floor.underlay && floor.underlay.name || '',
                    opacity: floor.underlay && floor.underlay.opacity != null ? Number(floor.underlay.opacity) : 70,
                    scale: floor.underlay && floor.underlay.scale != null ? Number(floor.underlay.scale) : 100,
                    x: floor.underlay && floor.underlay.x != null ? Number(floor.underlay.x) : 0,
                    y: floor.underlay && floor.underlay.y != null ? Number(floor.underlay.y) : 0,
                    locked: floor.underlay ? Boolean(floor.underlay.locked) : false
                },
                gridMetersPerCell: floor.gridMetersPerCell != null ? Number(floor.gridMetersPerCell) : 1,
                titleBlock: {
                    enabled: Boolean(floor.titleBlock && floor.titleBlock.enabled),
                    projectName: floor.titleBlock && floor.titleBlock.projectName || '',
                    drawnBy: floor.titleBlock && floor.titleBlock.drawnBy || '',
                    date: floor.titleBlock && floor.titleBlock.date || '',
                    scale: floor.titleBlock && floor.titleBlock.scale || '1:100'
                }
            };
        }

        function saveCurrentFloor() {
            const floor = floors.find(item => item.id === currentFloorId);
            if (!floor) return;
            floor.nodes = nodes;
            floor.connections = connections;
            floor.walls = walls;
            floor.rooms = rooms;
            floor.annotations = annotations;
            floor.dimensions = dimensions;
            floor.canvasWidth = getCurrentCanvasWidth();
            floor.canvasHeight = getCurrentCanvasHeight();
        }

        function renderFloorOptions() {
            const select = document.getElementById('floor-select');
            const nameInput = document.getElementById('floor-name-input');
            select.innerHTML = '';
            floors.forEach(floor => {
                const option = document.createElement('option');
                option.value = floor.id;
                option.textContent = floor.name;
                select.appendChild(option);
            });
            select.value = currentFloorId;
            document.getElementById('edit-floor-button').disabled = floors.length === 0;
            document.getElementById('delete-floor-button').disabled = floors.length <= 1;
            if (!editingFloorId && !nameInput.value.trim()) {
                nameInput.value = 'ชั้น ' + (floors.length + 1);
            }
        }

        function loadFloor(floor) {
            currentFloorId = floor.id;
            floor.canvasWidth = Number.isFinite(Number(floor.canvasWidth)) &&
                Number(floor.canvasWidth) > 0
                ? Number(floor.canvasWidth)
                : CANVAS_WIDTH;
            floor.canvasHeight = Number.isFinite(Number(floor.canvasHeight)) &&
                Number(floor.canvasHeight) > 0
                ? Number(floor.canvasHeight)
                : CANVAS_HEIGHT;
            nodes = floor.nodes.map(normalizeDeviceNode);
            connections = floor.connections;
            walls = floor.walls;
            rooms = floor.rooms;
            annotations = floor.annotations || [];
            dimensions = floor.dimensions || [];
            selectedNodeId = null;
            selectedTrunkTargetId = null;
            selectedWall = null;
            selectedRoom = null;
            selectedAnnotation = null;
            selectedDimension = null;
            marqueeSelected = [];
            resetDiagramHistory();
            renderFloorOptions();
            syncFloorToolControls();
            applyZoom();
            renderAll();
        }

        function getCurrentFloor() {
            return floors.find(floor => floor.id === currentFloorId);
        }

        function getCurrentCanvasWidth() {
            const floor = getCurrentFloor();
            return floor && Number.isFinite(Number(floor.canvasWidth)) &&
                Number(floor.canvasWidth) > 0
                ? Number(floor.canvasWidth)
                : CANVAS_WIDTH;
        }

        function getCurrentCanvasHeight() {
            const floor = getCurrentFloor();
            return floor && Number.isFinite(Number(floor.canvasHeight)) &&
                Number(floor.canvasHeight) > 0
                ? Number(floor.canvasHeight)
                : CANVAS_HEIGHT;
        }

        function getNodeCanvasSize(node) {
            const element = Array.from(nodesLayer.querySelectorAll('.network-node'))
                .find(item => item.dataset.id === String(node.id));
            return {
                width: Math.max(
                    node.width || 120,
                    element ? element.offsetWidth : 0
                ),
                height: Math.max(
                    node.height || 80,
                    element ? element.offsetHeight : 0
                )
            };
        }

        function ensureCanvasContains(maxX, maxY, increment) {
            const floor = getCurrentFloor();
            if (!floor || !Number.isFinite(maxX) || !Number.isFinite(maxY)) return false;

            const step = Math.max(GRID_SIZE, Number(increment) || 250);
            let canvasWidth = getCurrentCanvasWidth();
            let canvasHeight = getCurrentCanvasHeight();
            while (maxX > canvasWidth) canvasWidth += step;
            while (maxY > canvasHeight) canvasHeight += step;
            if (canvasWidth === getCurrentCanvasWidth() &&
                canvasHeight === getCurrentCanvasHeight()) return false;

            floor.canvasWidth = canvasWidth;
            floor.canvasHeight = canvasHeight;
            markDiagramChanged();
            applyZoom();
            return true;
        }

        function ensureCanvasContainsDiagram(increment) {
            let maxX = 0;
            let maxY = 0;
            const includePoint = (x, y) => {
                if (Number.isFinite(x)) maxX = Math.max(maxX, x);
                if (Number.isFinite(y)) maxY = Math.max(maxY, y);
            };
            nodes.forEach(node => {
                const size = getNodeCanvasSize(node);
                includePoint(node.x + size.width, node.y + size.height);
            });
            rooms.forEach(room => room.points.forEach(point =>
                includePoint(point.x, point.y)
            ));
            walls.forEach(wall => {
                includePoint(wall.x1, wall.y1);
                includePoint(wall.x2, wall.y2);
            });
            annotations.forEach(annotation => includePoint(annotation.x, annotation.y));
            dimensions.forEach(dimension => {
                if (dimension.start) {
                    includePoint(dimension.start.x, dimension.start.y);
                }
                if (dimension.end) {
                    includePoint(dimension.end.x, dimension.end.y);
                }
            });
            connections.forEach(connection => {
                (connection.routePoints || []).forEach(point =>
                    includePoint(point.x, point.y)
                );
            });
            const underlay = getCurrentFloor();
            const image = document.querySelector('#underlay-layer img');
            if (underlay && image) {
                includePoint(
                    underlay.underlay.x + image.offsetWidth,
                    underlay.underlay.y + image.offsetHeight
                );
            }
            return ensureCanvasContains(maxX, maxY, increment);
        }

        function syncFloorToolControls() {
            const floor = getCurrentFloor();
            if (!floor) return;
            document.getElementById('grid-meters-input').value =
                floor.gridMetersPerCell;
            const underlay = floor.underlay;
            document.getElementById('underlay-opacity').value = underlay.opacity;
            document.getElementById('underlay-opacity-value').textContent =
                underlay.opacity + '%';
            document.getElementById('underlay-scale').value = underlay.scale;
            document.getElementById('underlay-scale-value').textContent =
                underlay.scale + '%';
            const lockButton = document.getElementById('underlay-lock-button');
            lockButton.innerHTML = underlay.locked
                ? '<i class="fa-solid fa-lock"></i> ปลดล็อก'
                : '<i class="fa-solid fa-lock-open"></i> ล็อก';
            document.getElementById('title-block-enabled').checked =
                floor.titleBlock.enabled;
            document.getElementById('title-project-name').value =
                floor.titleBlock.projectName;
            document.getElementById('title-drawn-by').value =
                floor.titleBlock.drawnBy;
            document.getElementById('title-date').value = floor.titleBlock.date;
            document.getElementById('title-scale').value = floor.titleBlock.scale;
        }

        function uploadFloorUnderlay(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            if (!/^image\/(png|jpeg|webp)$/.test(file.type) || file.size > 12 * 1024 * 1024) {
                alert('รองรับไฟล์ PNG, JPG หรือ WebP ขนาดไม่เกิน 12 MB');
                event.target.value = '';
                return;
            }
            const formData = new FormData();
            formData.append('underlay', file);
            fetch('api.php?action=upload_underlay', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json().then(data => {
                if (!response.ok || data.status !== 'success' || !data.url) {
                    throw new Error(data.message || 'ไม่สามารถอัปโหลดรูปแปลนได้');
                }
                const floor = getCurrentFloor();
                if (!floor) throw new Error('ไม่พบชั้นปัจจุบัน');
                floor.underlay.url = data.url;
                floor.underlay.dataUrl = '';
                floor.underlay.name = file.name;
                renderUnderlay();
                saveCurrentFloor();
                markDiagramChanged();
            }))
            .catch(error => alert('อัปโหลดรูปแปลนไม่สำเร็จ: ' + error.message))
            .finally(() => { event.target.value = ''; });
        }

        function updateUnderlayOpacity(value) {
            const floor = getCurrentFloor();
            if (!floor) return;
            floor.underlay.opacity = Number(value);
            markDiagramChanged();
            document.getElementById('underlay-opacity-value').textContent =
                value + '%';
            renderUnderlay();
        }

        function updateUnderlayScale(value) {
            const floor = getCurrentFloor();
            if (!floor) return;
            floor.underlay.scale = Number(value);
            markDiagramChanged();
            document.getElementById('underlay-scale-value').textContent =
                value + '%';
            renderUnderlay();
        }

        function toggleUnderlayLock() {
            const floor = getCurrentFloor();
            if (!floor) return;
            floor.underlay.locked = !floor.underlay.locked;
            markDiagramChanged();
            syncFloorToolControls();
            renderUnderlay();
        }

        function removeFloorUnderlay() {
            const floor = getCurrentFloor();
            if (!floor) return;
            floor.underlay.dataUrl = '';
            floor.underlay.url = '';
            floor.underlay.name = '';
            floor.underlay.x = 0;
            floor.underlay.y = 0;
            markDiagramChanged();
            document.getElementById('underlay-upload').value = '';
            renderUnderlay();
        }

        function renderUnderlay() {
            const layer = document.getElementById('underlay-layer');
            if (!layer) return;
            layer.replaceChildren();
            const floor = getCurrentFloor();
            if (!floor || !(floor.underlay.url || floor.underlay.dataUrl)) return;
            const image = document.createElement('img');
            image.src = floor.underlay.url || floor.underlay.dataUrl;
            image.alt = floor.underlay.name || 'Floor plan underlay';
            image.draggable = false;
            image.style.left = floor.underlay.x + 'px';
            image.style.top = floor.underlay.y + 'px';
            image.style.opacity = (floor.underlay.opacity / 100).toString();
            image.style.width = 'auto';
            image.style.height = 'auto';
            image.onload = () => {
                const scale = floor.underlay.scale / 100;
                image.style.width = (image.naturalWidth * scale) + 'px';
                image.style.height = (image.naturalHeight * scale) + 'px';
                if (getCurrentFloor() === floor) {
                    ensureCanvasContains(
                        floor.underlay.x + image.offsetWidth,
                        floor.underlay.y + image.offsetHeight,
                        250
                    );
                }
            };
            if (!floor.underlay.locked) {
                image.classList.add('draggable-underlay');
                image.onmousedown = startUnderlayDrag;
            }
            layer.appendChild(image);
        }

        function startUnderlayDrag(event) {
            if (event.button !== 0) return;
            const floor = getCurrentFloor();
            if (!floor) return;
            underlayDrag = {
                floor,
                startClientX: event.clientX,
                startClientY: event.clientY,
                startX: floor.underlay.x,
                startY: floor.underlay.y
            };
            event.preventDefault();
            event.stopPropagation();
        }

        function updateUnderlayDrag(event) {
            if (!underlayDrag) return;
            const x = underlayDrag.startX +
                (event.clientX - underlayDrag.startClientX) / zoomLevel;
            const y = underlayDrag.startY +
                (event.clientY - underlayDrag.startClientY) / zoomLevel;
            if (x !== underlayDrag.floor.underlay.x || y !== underlayDrag.floor.underlay.y) {
                if (!underlayDrag.changed) markDiagramChanged();
                underlayDrag.changed = true;
                underlayDrag.floor.underlay.x = x;
                underlayDrag.floor.underlay.y = y;
            }
            const image = document.querySelector('#underlay-layer img');
            if (image) {
                image.style.left = underlayDrag.floor.underlay.x + 'px';
                image.style.top = underlayDrag.floor.underlay.y + 'px';
                ensureCanvasContains(
                    underlayDrag.floor.underlay.x + image.offsetWidth,
                    underlayDrag.floor.underlay.y + image.offsetHeight,
                    250
                );
            }
        }

        function updateGridScale(value) {
            const floor = getCurrentFloor();
            if (!floor) return;
            const meters = Math.max(0.1, Number(value) || 1);
            floor.gridMetersPerCell = meters;
            markDiagramChanged();
            document.getElementById('grid-meters-input').value = meters;
            renderAll();
        }

        function updateTitleBlockField(field, value) {
            const floor = getCurrentFloor();
            if (!floor) return;
            floor.titleBlock[field] = value;
            markDiagramChanged();
            renderTitleBlock();
        }

        function getCableNodeCountSummary() {
            const counts = {};
            nodes.filter(node => node.type !== 'Door').forEach(node => {
                const type = node.type || 'อุปกรณ์';
                counts[type] = (counts[type] || 0) + 1;
            });
            return counts;
        }

        function renderTitleBlock() {
            const titleBlock = document.getElementById('title-block');
            if (!titleBlock) return;
            const floor = getCurrentFloor();
            titleBlock.replaceChildren();
            titleBlock.classList.toggle('visible', Boolean(floor && floor.titleBlock.enabled));
            if (!floor || !floor.titleBlock.enabled) return;
            const counts = getCableNodeCountSummary();
            const totalCableLength = connections.reduce((sum, connection) =>
                sum + calculateCableLength(connection), 0);
            const rows = [
                ['โครงการ', floor.titleBlock.projectName || '-'],
                ['ชั้น', floor.name],
                ['ผู้เขียนแบบ', floor.titleBlock.drawnBy || '-'],
                ['วันที่', floor.titleBlock.date || '-'],
                ['มาตราส่วน', floor.titleBlock.scale || '1:100'],
                ['อุปกรณ์', nodes.filter(node => node.type !== 'Door').length + ' ชิ้น'],
                ['ความยาวสาย', totalCableLength.toFixed(1) + ' ม.'],
                ['สรุปชนิด', Object.entries(counts).map(([type, count]) =>
                    type + ': ' + count).join(' · ') || '-']
            ];
            rows.forEach(([label, value]) => {
                const cell = document.createElement('div');
                cell.style.borderRight = '1px solid currentColor';
                cell.style.borderBottom = '1px solid currentColor';
                cell.style.padding = '6px';
                cell.innerHTML =
                    '<strong style="display:block">' + escapeHtml(label) +
                    '</strong><span>' + escapeHtml(value) + '</span>';
                titleBlock.appendChild(cell);
            });
        }

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, char =>
                ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char]
            );
        }

        function resetDrawingModes() {
            isRoomMode = false;
            isRoomEraseMode = false;
            isBranchCableMode = false;
            resetBlueprintDrawingTools();
            clearPdfAreaSelection();
            clearCableTypeSelection();
            if (pendingConnection) pendingConnection.line.remove();
            if (pendingRoom) pendingRoom.rect.remove();
            pendingConnection = null;
            pendingRoom = null;
            const branchButton = document.getElementById('branch-cable-button');
            branchButton.classList.remove('active-branch-mode');
            branchButton.setAttribute('aria-pressed', 'false');
            document.getElementById('branch-cable-status').textContent = 'ปิด';
            document.getElementById('btn-room-mode').classList.remove('active-room-mode');
            document.getElementById('btn-room-erase-mode').classList.remove('active-erase-mode');
            document.getElementById('room-status').innerText = 'ปิด';
            document.getElementById('room-erase-status').innerText = 'ปิด';
        }

        function changeFloor(floorId) {
            const floor = floors.find(item => item.id === floorId);
            if (!floor) {
                renderFloorOptions();
                return;
            }
            if (editingFloorId) cancelFloorRename();
            saveCurrentFloor();
            resetDrawingModes();
            loadFloor(floor);
        }

        function setFloorNameEditorMode(isEditing) {
            const label = document.getElementById('floor-name-label');
            const input = document.getElementById('floor-name-input');
            const submitButton = document.getElementById('floor-name-submit-button');
            const icon = submitButton.querySelector('i');

            label.textContent = isEditing ? 'แก้ไขชื่อชั้น' : 'ชื่อหน้ากระดาษใหม่';
            input.placeholder = isEditing ? 'ระบุชื่อชั้น' : 'เช่น ชั้น 2';
            submitButton.classList.toggle('btn-primary', isEditing);
            submitButton.classList.toggle('btn-secondary', !isEditing);
            submitButton.setAttribute('aria-label', isEditing ? 'บันทึกชื่อชั้น' : 'เพิ่มชั้น');
            submitButton.title = isEditing ? 'บันทึกชื่อชั้น' : 'เพิ่มชั้น';
            icon.className = isEditing ? 'fa-solid fa-check' : 'fa-solid fa-plus';
            document.getElementById('floor-name-cancel-button').hidden = !isEditing;
        }

        function startFloorRename() {
            if (editingFloorId) {
                cancelFloorRename();
                return;
            }
            const floor = floors.find(item => item.id === currentFloorId);
            if (!floor) throw new Error('ไม่พบชั้นปัจจุบัน');

            editingFloorId = floor.id;
            const input = document.getElementById('floor-name-input');
            input.value = floor.name;
            setFloorNameEditorMode(true);
            input.focus();
            input.select();
        }

        function cancelFloorRename() {
            editingFloorId = null;
            setFloorNameEditorMode(false);
            document.getElementById('floor-name-input').value = 'ชั้น ' + (floors.length + 1);
        }

        function submitFloorName() {
            if (editingFloorId) {
                saveFloorRename();
            } else {
                addFloor();
            }
        }

        function saveFloorRename() {
            const floor = floors.find(item => item.id === editingFloorId);
            if (!floor) throw new Error('ไม่พบชั้นที่กำลังแก้ไข');

            const input = document.getElementById('floor-name-input');
            const name = input.value.trim();
            if (!name) {
                alert('กรุณาระบุชื่อชั้น');
                input.focus();
                return;
            }
            if (floors.some(item =>
                item.id !== floor.id && item.name.toLowerCase() === name.toLowerCase()
            )) {
                alert('มีหน้ากระดาษชื่อนี้แล้ว');
                input.focus();
                return;
            }

            floor.name = name;
            markDiagramChanged();
            cancelFloorRename();
            renderFloorOptions();
        }

        function addFloor() {
            saveCurrentFloor();
            const nameInput = document.getElementById('floor-name-input');
            const name = nameInput.value.trim();
            if (!name) {
                alert('กรุณาระบุชื่อหน้ากระดาษใหม่');
                nameInput.focus();
                return;
            }
            if (floors.some(floor => floor.name.toLowerCase() === name.toLowerCase())) {
                alert('มีหน้ากระดาษชื่อนี้แล้ว');
                nameInput.focus();
                return;
            }
            resetDrawingModes();
            const floor = normalizeFloor({
                id: 'floor_' + Date.now(),
                name: name
            }, floors.length);
            floors.push(floor);
            markDiagramChanged();
            nameInput.value = '';
            loadFloor(floor);
        }

        function deleteCurrentFloor() {
            if (floors.length <= 1) return;

            const floorIndex = floors.findIndex(item => item.id === currentFloorId);
            if (floorIndex < 0) throw new Error('ไม่พบชั้นปัจจุบัน');
            const floor = floors[floorIndex];
            const nextFloor = floors[floorIndex === 0 ? 1 : floorIndex - 1];

            showDeleteConfirmation(
                'ยืนยันการลบชั้น',
                'ชั้น "' + floor.name + '" พร้อมอุปกรณ์และสายทั้งหมดจะถูกลบออกจากระบบ',
                'ลบชั้น',
                () => {
                    markDiagramChanged();
                    floors = floors.filter(item => item.id !== floor.id);
                    cancelFloorRename();
                    resetDrawingModes();
                    loadFloor(nextFloor);
                }
            );
        }

        // ระบบจัดการ Modal ข้อมูล IT Asset
        function openModal(node) {
            const asset = node.asset || {};
            document.getElementById('edit-node-id').value = node.id;
            document.getElementById('asset-name').value =
                asset.name == null ? getNodeDisplayName(node) : asset.name;
            document.getElementById('asset-type').value = node.type || '';
            document.getElementById('asset-ip').value = asset.ip || '';
            document.getElementById('asset-sn').value = asset.sn || '';
            document.getElementById('asset-model').value = asset.model || '';
            document.getElementById('asset-location').value = asset.location || '';
            document.getElementById('asset-note').value = asset.note || '';
            document.getElementById('asset-modal').style.display = 'flex';
        }

        function openConnectionModal(connection) {
            if (isRoomMode || isRoomEraseMode) return;
            const source = nodes.find(node => node.id === connection.from);
            const target = nodes.find(node => node.id === connection.to);
            if (!source || !target) return;

            editingConnectionDetails = connection;
            document.getElementById('connection-endpoint-summary').textContent =
                getConnectionSummary(connection, source, target);
            document.getElementById('connection-endpoint-summary').textContent +=
                ' · ระยะประมาณ ' + calculateCableLength(connection).toFixed(1) + ' ม.';
            document.getElementById('connection-type-display').value =
                connection.type === 'fiber' ? 'Fiber Optic' : 'RJ45';
            document.getElementById('connection-from-port-label').textContent =
                'พอร์ตต้นทาง (' + getNodeDisplayName(source) + ')';
            document.getElementById('connection-to-port-label').textContent =
                'พอร์ตปลายทาง (' + getNodeDisplayName(target) + ')';
            document.getElementById('connection-from-port').value = connection.fromPort || '';
            document.getElementById('connection-to-port').value = connection.toPort || '';
            document.getElementById('connection-from-side').value =
                isConnectionSide(connection.fromSide) ? connection.fromSide : 'auto';
            document.getElementById('connection-to-side').value =
                isConnectionSide(connection.toSide) ? connection.toSide : 'auto';
            document.getElementById('connection-vlan').value = connection.vlan || '';
            document.getElementById('connection-modal').style.display = 'flex';
        }

        function closeConnectionModal() {
            document.getElementById('connection-modal').style.display = 'none';
            editingConnectionDetails = null;
        }

        function saveConnectionDetails(event) {
            event.preventDefault();
            if (!editingConnectionDetails ||
                !connections.includes(editingConnectionDetails)) {
                throw new Error('ไม่พบสายที่กำลังแก้ไข');
            }

            editingConnectionDetails.fromPort =
                document.getElementById('connection-from-port').value.trim();
            editingConnectionDetails.toPort =
                document.getElementById('connection-to-port').value.trim();
            editingConnectionDetails.fromSide =
                document.getElementById('connection-from-side').value;
            editingConnectionDetails.toSide =
                document.getElementById('connection-to-side').value;
            if (editingConnectionDetails.fromSide === 'bottom' &&
                editingConnectionDetails.toSide === 'bottom' &&
                (!Array.isArray(editingConnectionDetails.routePoints) ||
                    !editingConnectionDetails.routePoints.length)) {
                const source = nodes.find(node => node.id === editingConnectionDetails.from);
                const target = nodes.find(node => node.id === editingConnectionDetails.to);
                if (!source || !target) throw new Error('ไม่พบอุปกรณ์ต้นทางหรือปลายทาง');
                editingConnectionDetails.routePoints = [
                    getBottomConnectionRoutePoint(source, target)
                ];
            }
            editingConnectionDetails.vlan =
                document.getElementById('connection-vlan').value.trim();
            closeConnectionModal();
            renderAll();
        }

        function deleteCurrentConnection() {
            if (!editingConnectionDetails) {
                throw new Error('ไม่พบสายที่กำลังแก้ไข');
            }

            const connection = editingConnectionDetails;
            showDeleteConfirmation(
                'ยืนยันการลบสาย',
                'สายเชื่อมต่อนี้จะถูกลบออกจากแผนผัง',
                'ลบสาย',
                () => {
                    connections = connections.filter(item => item !== connection);
                    closeConnectionModal();
                    renderAll();
                }
            );
        }

        function closeModal() {
            document.getElementById('asset-modal').style.display = 'none';
        }

        function saveAssetDetails(e) {
            e.preventDefault();
            const id = document.getElementById('edit-node-id').value;
            const node = nodes.find(n => n.id === id);
            if (node) {
                node.asset = node.asset || {};
                node.asset.name = document.getElementById('asset-name').value;
                node.asset.ip = document.getElementById('asset-ip').value;
                node.asset.sn = document.getElementById('asset-sn').value;
                node.asset.model = document.getElementById('asset-model').value;
                node.asset.location = document.getElementById('asset-location').value;
                node.asset.note = document.getElementById('asset-note').value;
            }
            closeModal();
            renderAll();
        }

        function deleteCurrentNode() {
            const id = document.getElementById('edit-node-id').value;
            showDeleteConfirmation(
                'ยืนยันการลบอุปกรณ์',
                'การดำเนินการนี้จะลบอุปกรณ์และสายที่เชื่อมต่อทั้งหมดออกจากระบบ',
                'ลบอุปกรณ์',
                () => {
                    nodes = nodes.filter(node => node.id !== id);
                    connections = connections.filter(connection =>
                        connection.from !== id && connection.to !== id
                    );
                    closeModal();
                    renderAll();
                }
            );
        }

        function showDeleteConfirmation(title, description, buttonLabel, onConfirm) {
            pendingDeleteAction = onConfirm;
            document.getElementById('delete-confirm-title').textContent = title;
            document.getElementById('delete-confirm-description').textContent = description;
            document.getElementById('delete-confirm-button-label').textContent = buttonLabel;
            deleteDialogReturnFocus = document.activeElement;
            document.getElementById('delete-confirm-modal').style.display = 'flex';
            document.getElementById('cancel-delete-button').focus();
        }

        function cancelDeleteConfirmation() {
            document.getElementById('delete-confirm-modal').style.display = 'none';
            pendingDeleteAction = null;
            const returnFocus = deleteDialogReturnFocus;
            deleteDialogReturnFocus = null;
            if (returnFocus && typeof returnFocus.focus === 'function') {
                returnFocus.focus();
            }
        }

        function confirmDeleteAction() {
            if (typeof pendingDeleteAction !== 'function') {
                throw new Error('ไม่มีรายการลบที่รอยืนยัน');
            }
            const action = pendingDeleteAction;
            pendingDeleteAction = null;
            document.getElementById('delete-confirm-modal').style.display = 'none';
            deleteDialogReturnFocus = null;
            action();
        }

        function handleDeleteConfirmBackdrop(event) {
            if (event.target === event.currentTarget) {
                cancelDeleteConfirmation();
            }
        }

        function exportAssetsCsv() {
            saveCurrentFloor();
            const rows = [[
                'ประเภทข้อมูล',
                'ชั้น',
                'ชื่ออุปกรณ์',
                'ประเภทอุปกรณ์',
                'IP Address',
                'S/N',
                'ยี่ห้อ/รุ่น',
                'สถานที่ติดตั้ง',
                'อุปกรณ์ต้นทาง',
                'พอร์ตต้นทาง',
                'อุปกรณ์ปลายทาง',
                'พอร์ตปลายทาง',
                'VLAN',
                'ความยาวสาย (เมตร)'
            ]];
            const previousState = {
                currentFloorId,
                nodes,
                connections,
                walls,
                rooms,
                renderedConnectionPaths
            };
            try {
                floors.forEach(floor => {
                    currentFloorId = floor.id;
                    nodes = floor.nodes;
                    connections = floor.connections;
                    walls = floor.walls;
                    rooms = floor.rooms;
                    renderedConnectionPaths = new Map();
                    nodes.filter(node => node.type !== 'Door').forEach(node => {
                        const asset = node.asset || {};
                        rows.push([
                            'อุปกรณ์',
                            floor.name,
                            asset.name || node.name || '',
                            node.type || '',
                            asset.ip || '',
                            asset.sn || '',
                            asset.model || '',
                            asset.location || asset.note || '',
                            '',
                            '',
                            '',
                            '',
                            '',
                            ''
                        ]);
                    });
                    connections.forEach(connection => {
                        const source = nodes.find(node => node.id === connection.from);
                        const target = nodes.find(node => node.id === connection.to);
                        rows.push([
                            'สายเชื่อมต่อ',
                            floor.name,
                            '',
                            connection.type === 'fiber' ? 'Fiber Optic' : 'RJ45',
                            '',
                            '',
                            '',
                            '',
                            source ? (source.asset && source.asset.name || source.name || source.type || '') : '',
                            connection.fromPort || '',
                            target ? (target.asset && target.asset.name || target.name || target.type || '') : '',
                            connection.toPort || '',
                            connection.vlan || '',
                            calculateCableLength(connection).toFixed(1)
                        ]);
                    });
                });
            } finally {
                currentFloorId = previousState.currentFloorId;
                nodes = previousState.nodes;
                connections = previousState.connections;
                walls = previousState.walls;
                rooms = previousState.rooms;
                renderedConnectionPaths = previousState.renderedConnectionPaths;
            }

            const csv = '\uFEFF' + rows.map(row => row.map(value => {
                const text = String(value == null ? '' : value);
                return '"' + text.replace(/"/g, '""') + '"';
            }).join(',')).join('\r\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'network-assets.csv';
            link.click();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        function clearCanvas() {
            showDeleteConfirmation(
                'ยืนยันการล้างแผนผัง',
                'อุปกรณ์ สาย ผนัง ห้อง และคำอธิบายทั้งหมดบนชั้นนี้จะถูกลบออก',
                'ล้างแผนผัง',
                () => {
                    clearPdfAreaSelection();
                    nodes = [];
                    connections = [];
                    walls = [];
                    rooms = [];
                    annotations = [];
                    dimensions = [];
                    selectedNodeId = null;
                    selectedTrunkTargetId = null;
                    selectedWall = null;
                    selectedRoom = null;
                    selectedAnnotation = null;
                    selectedDimension = null;
                    marqueeSelected = [];
                    saveCurrentFloor();
                    renderAll();
                }
            );
        }

        function deleteSelectedObjects() {
            const selectedItems = marqueeSelected.slice();
            if (selectedNodeId) {
                const node = nodes.find(item => item.id === selectedNodeId);
                if (node && !selectedItems.some(item => item.type === 'node' && item.value === node)) {
                    selectedItems.push({ type: 'node', value: node });
                }
            }
            if (selectedWall && !selectedItems.some(item =>
                item.type === 'wall' && item.value === selectedWall)) {
                selectedItems.push({ type: 'wall', value: selectedWall });
            }
            if (selectedRoom && !selectedItems.some(item =>
                item.type === 'room' && item.value === selectedRoom)) {
                selectedItems.push({ type: 'room', value: selectedRoom });
            }
            if (selectedAnnotation && !selectedItems.some(item =>
                item.type === 'annotation' && item.value === selectedAnnotation)) {
                selectedItems.push({ type: 'annotation', value: selectedAnnotation });
            }
            if (selectedDimension && !selectedItems.some(item =>
                item.type === 'dimension' && item.value === selectedDimension)) {
                selectedItems.push({ type: 'dimension', value: selectedDimension });
            }
            if (!selectedItems.length) return;

            const deletedNodeIds = new Set(
                selectedItems.filter(item => item.type === 'node').map(item => item.value.id)
            );
            const deletedRooms = selectedItems
                .filter(item => item.type === 'room')
                .map(item => item.value);
            const deletedAnnotations = new Set(
                selectedItems.filter(item => item.type === 'annotation').map(item => item.value)
            );
            const deletedDimensions = new Set(
                selectedItems.filter(item => item.type === 'dimension').map(item => item.value)
            );
            const deletedWalls = new Set(
                selectedItems.filter(item => item.type === 'wall').map(item => item.value)
            );

            nodes = nodes.filter(node => !deletedNodeIds.has(node.id));
            connections = connections.filter(connection =>
                !deletedNodeIds.has(connection.from) && !deletedNodeIds.has(connection.to)
            );
            rooms = rooms.filter(room => !deletedRooms.includes(room));
            deletedRooms.forEach(room => {
                walls.forEach(wall => {
                    if (roomUsesWall(room, wall) &&
                        !rooms.some(remainingRoom => roomUsesWall(remainingRoom, wall))) {
                        deletedWalls.add(wall);
                    }
                });
            });
            walls = walls.filter(wall => !deletedWalls.has(wall));
            annotations = annotations.filter(annotation => !deletedAnnotations.has(annotation));
            dimensions = dimensions.filter(dimension => !deletedDimensions.has(dimension));
            selectedNodeId = null;
            selectedWall = null;
            selectedRoom = null;
            selectedAnnotation = null;
            selectedDimension = null;
            marqueeSelected = [];
            saveCurrentFloor();
            renderAll();
        }

        document.addEventListener('keydown', event => {
            const isEditable = event.target instanceof HTMLElement &&
                (event.target.isContentEditable ||
                    ['INPUT', 'TEXTAREA', 'SELECT'].includes(event.target.tagName));
            const modalIsOpen = Array.from(document.querySelectorAll('.modal'))
                .some(modal => getComputedStyle(modal).display !== 'none');
            if (!isEditable && !modalIsOpen && (event.ctrlKey || event.metaKey)) {
                const key = event.key.toLowerCase();
                if (key === 'z' && !event.shiftKey) {
                    undoDiagram();
                    event.preventDefault();
                    return;
                }
                if (key === 'y' || (key === 'z' && event.shiftKey)) {
                    redoDiagram();
                    event.preventDefault();
                    return;
                }
            }
            if (!isEditable && !modalIsOpen &&
                (event.key === 'Delete' || event.key === 'Backspace')) {
                deleteSelectedObjects();
                event.preventDefault();
                return;
            }
            if (!isEditable && event.code === 'Space') {
                isSpacePressed = true;
                canvasArea.classList.add('space-pan-ready');
                event.preventDefault();
            }
            if (!isEditable && event.key.toLowerCase() === 'r' && selectedNodeId) {
                const node = nodes.find(item => item.id === selectedNodeId);
                if (node) {
                    if (node.type === 'Door') {
                        if (event.shiftKey) {
                            node.flipHinge = !node.flipHinge;
                        } else {
                            node.flipSwing = !node.flipSwing;
                        }
                    } else {
                        node.rotation = ((node.rotation || 0) + 90) % 360;
                    }
                    renderAll();
                    event.preventDefault();
                }
            }
            if (!isEditable && event.key.toLowerCase() === 'r' && selectedWall) {
                rotateSelectedWall();
                event.preventDefault();
            }
            if (event.key === 'Escape' &&
                document.getElementById('delete-confirm-modal').style.display === 'flex') {
                cancelDeleteConfirmation();
            } else if (event.key === 'Escape' &&
                document.getElementById('connection-modal').style.display === 'flex') {
                closeConnectionModal();
            } else if (event.key === 'Escape' && isPdfAreaSelectionMode) {
                cancelPdfAreaSelectionMode();
            } else if (event.key === 'Escape' && selectedPdfArea) {
                clearPdfAreaSelection();
            } else if (event.key === 'Escape' &&
                (isFreeWallMode || isDimensionMode || isDoorMode || isAnnotationMode)) {
                resetDrawingModes();
                renderAll();
            }
        });

        document.addEventListener('keyup', event => {
            if (event.code === 'Space') {
                isSpacePressed = false;
                canvasArea.classList.remove('space-pan-ready');
            }
        });

        window.addEventListener('blur', () => {
            isSpacePressed = false;
            canvasPanning = null;
            canvasArea.classList.remove('space-pan-ready', 'panning');
        });

        // เชื่อมต่อ PHP Backend (Save & Load)
        function saveDiagram() {
            const data = getDiagramSaveData();
            const serializedData = JSON.stringify(data);
            const saveRevision = unsavedChangeRevision;
            fetch('api.php?action=save', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: serializedData
            })
            .then(res => res.json().then(response => {
                if (!res.ok || response.status !== 'success') {
                    throw new Error(response.message || 'ไม่สามารถบันทึกข้อมูลได้');
                }
                savedDiagramSnapshot = serializedData;
                if (unsavedChangeRevision === saveRevision) {
                    hasUnsavedChanges = false;
                } else {
                    refreshUnsavedChanges();
                }
                alert(response.message);
            }))
            .catch(error => alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' + error.message));
        }

        function loadDiagram() {
            fetch('api.php?action=load')
            .then(res => res.json())
            .then(data => {
                if (!data) {
                    savedDiagramSnapshot = getDiagramSaveSnapshot();
                    hasUnsavedChanges = false;
                    return;
                }
                if (Array.isArray(data.floors) && data.floors.length) {
                    floors = data.floors.map(normalizeFloor);
                    const selectedFloor = floors.find(floor => floor.id === data.currentFloorId) || floors[0];
                    loadFloor(selectedFloor);
                    savedDiagramSnapshot = getDiagramSaveSnapshot();
                    hasUnsavedChanges = false;
                    return;
                }

                const initialFloor = normalizeFloor({
                    id: 'floor_1',
                    name: 'ชั้น 1',
                    nodes: data.nodes || [],
                    connections: data.connections || [],
                    walls: data.walls || [],
                    rooms: data.rooms || []
                }, 0);
                floors = [initialFloor];
                loadFloor(initialFloor);
                savedDiagramSnapshot = getDiagramSaveSnapshot();
                hasUnsavedChanges = false;
            })
            .catch(error => {
                console.error('ไม่สามารถโหลดข้อมูลแผนผังได้', error);
                alert('ไม่สามารถโหลดข้อมูลแผนผังได้: ' + error.message);
            });
        }
    </script>
</body>
</html>