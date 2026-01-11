<div class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Editor Toolbar -->
    <div class="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <h1 class="text-lg font-bold text-gray-900">Editor: <?= $data['product']->title; ?></h1>
            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Beta Mode</span>
        </div>
        <div class="flex items-center gap-3">
            <button id="saveDraftBtn" class="text-gray-600 hover:text-primary text-sm font-medium">Simpan Draft</button>
            <button id="downloadBtn" class="bg-primary text-white px-4 py-2 rounded hover:bg-primary-dark text-sm font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download Hasil
            </button>
        </div>
    </div>

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar Tools -->
        <div class="w-72 bg-white border-r border-gray-200 flex flex-col overflow-y-auto">
            <div class="p-4 space-y-6">
                <!-- Add Text -->
                <div>
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Teks</h3>
                    <div class="grid grid-cols-1 gap-2">
                        <button onclick="addText('Heading', {fontSize: 32, fontWeight: 'bold'})" class="text-left px-4 py-3 border border-gray-200 rounded hover:bg-gray-50 font-bold text-xl">Tambahkan Judul</button>
                        <button onclick="addText('Subheading', {fontSize: 24, fontWeight: 'medium'})" class="text-left px-4 py-3 border border-gray-200 rounded hover:bg-gray-50 font-medium text-lg">Tambahkan Subjudul</button>
                        <button onclick="addText('Body text', {fontSize: 16, fontWeight: 'normal'})" class="text-left px-4 py-3 border border-gray-200 rounded hover:bg-gray-50 text-sm">Tambahkan Teks Isi</button>
                    </div>
                </div>

                <!-- Add Image -->
                <div>
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Gambar</h3>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary transition-colors cursor-pointer" onclick="document.getElementById('imgUpload').click()">
                        <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="mt-2 block text-xs font-medium text-gray-600">Upload Gambar</span>
                        <input type="file" id="imgUpload" class="hidden" accept="image/*" onchange="handleImageUpload(this)">
                    </div>
                </div>

                <!-- Shapes -->
                <div>
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Elemen</h3>
                    <div class="grid grid-cols-3 gap-2">
                        <button onclick="addRect()" class="h-12 border border-gray-200 rounded flex items-center justify-center hover:bg-gray-50">
                            <div class="w-6 h-6 bg-gray-400"></div>
                        </button>
                        <button onclick="addCircle()" class="h-12 border border-gray-200 rounded flex items-center justify-center hover:bg-gray-50">
                            <div class="w-6 h-6 bg-gray-400 rounded-full"></div>
                        </button>
                        <button onclick="addTriangle()" class="h-12 border border-gray-200 rounded flex items-center justify-center hover:bg-gray-50">
                            <div class="w-0 h-0 border-l-[10px] border-l-transparent border-r-[10px] border-r-transparent border-b-[20px] border-b-gray-400"></div>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Properties Panel (Dynamic) -->
            <div id="propertiesPanel" class="mt-auto border-t border-gray-200 p-4 bg-gray-50 hidden">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Properti</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500">Warna</label>
                        <input type="color" id="colorPicker" class="w-full h-8 cursor-pointer rounded" onchange="updateColor(this.value)">
                    </div>
                    <button onclick="deleteActiveObject()" class="w-full bg-red-100 text-red-600 py-1 px-2 rounded text-xs font-bold hover:bg-red-200">Hapus Elemen</button>
                </div>
            </div>
        </div>

        <!-- Canvas Area -->
        <div class="flex-1 bg-gray-100 overflow-auto flex items-center justify-center p-8 relative">
            <div class="shadow-2xl">
                <canvas id="designCanvas" width="800" height="600"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Fabric.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>

<script>
    // Initialize Canvas
    const canvas = new fabric.Canvas('designCanvas', {
        backgroundColor: '#ffffff'
    });

    // Load Template Image (if exists)
    const templateImage = "<?= $data['product']->image_url ? BASEURL . '/uploads/' . $data['product']->image_url : ''; ?>";
    if (templateImage) {
        fabric.Image.fromURL(templateImage, function(img) {
            // Scale image to fit canvas if needed
            const scale = Math.min(canvas.width / img.width, canvas.height / img.height);
            img.set({
                scaleX: scale,
                scaleY: scale,
                left: (canvas.width - img.width * scale) / 2,
                top: (canvas.height - img.height * scale) / 2,
                selectable: false // Make background template non-selectable initially
            });
            canvas.add(img);
            canvas.sendToBack(img);
        }, { crossOrigin: 'anonymous' });
    }

    // --- Tool Functions ---

    function addText(text, options) {
        const textbox = new fabric.Textbox(text, {
            left: canvas.width / 2 - 100,
            top: canvas.height / 2,
            width: 200,
            fontSize: options.fontSize || 20,
            fontWeight: options.fontWeight || 'normal',
            fontFamily: 'Arial',
            fill: '#000000',
            textAlign: 'center'
        });
        canvas.add(textbox);
        canvas.setActiveObject(textbox);
    }

    function addRect() {
        const rect = new fabric.Rect({
            left: canvas.width / 2 - 50,
            top: canvas.height / 2 - 50,
            fill: '#cccccc',
            width: 100,
            height: 100
        });
        canvas.add(rect);
        canvas.setActiveObject(rect);
    }

    function addCircle() {
        const circle = new fabric.Circle({
            left: canvas.width / 2,
            top: canvas.height / 2,
            fill: '#cccccc',
            radius: 50,
            originX: 'center',
            originY: 'center'
        });
        canvas.add(circle);
        canvas.setActiveObject(circle);
    }

    function addTriangle() {
        const triangle = new fabric.Triangle({
            left: canvas.width / 2,
            top: canvas.height / 2,
            fill: '#cccccc',
            width: 100,
            height: 100,
            originX: 'center',
            originY: 'center'
        });
        canvas.add(triangle);
        canvas.setActiveObject(triangle);
    }

    function handleImageUpload(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                fabric.Image.fromURL(e.target.result, function(img) {
                    img.scaleToWidth(200);
                    canvas.add(img);
                    canvas.centerObject(img);
                    canvas.setActiveObject(img);
                });
            }
            reader.readAsDataURL(input.files[0]);
        }
        input.value = ''; // Reset input
    }

    function deleteActiveObject() {
        const activeObjects = canvas.getActiveObjects();
        if (activeObjects.length) {
            canvas.discardActiveObject();
            activeObjects.forEach(function(object) {
                canvas.remove(object);
            });
        }
    }

    function updateColor(color) {
        const activeObject = canvas.getActiveObject();
        if (activeObject) {
            if (activeObject.type === 'textbox' || activeObject.type === 'i-text') {
                activeObject.set('fill', color);
            } else {
                activeObject.set('fill', color);
            }
            canvas.requestRenderAll();
        }
    }

    // --- UI Interactions ---

    // Show properties panel when object selected
    canvas.on('selection:created', showProperties);
    canvas.on('selection:updated', showProperties);
    canvas.on('selection:cleared', hideProperties);

    function showProperties() {
        document.getElementById('propertiesPanel').classList.remove('hidden');
    }

    function hideProperties() {
        document.getElementById('propertiesPanel').classList.add('hidden');
    }

    // Download Button
    document.getElementById('downloadBtn').addEventListener('click', function() {
        const dataURL = canvas.toDataURL({
            format: 'png',
            quality: 1
        });
        const link = document.createElement('a');
        link.download = 'design-kingdesain.png';
        link.href = dataURL;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });

    // Save Draft Button (Simulation)
    document.getElementById('saveDraftBtn').addEventListener('click', function() {
        const json = JSON.stringify(canvas.toJSON());
        
        // Simulate AJAX
        const btn = this;
        const originalText = btn.innerText;
        btn.innerText = 'Menyimpan...';
        
        setTimeout(() => {
            alert('Draft berhasil disimpan (Simulasi)');
            btn.innerText = originalText;
        }, 1000);

        // In real implementation:
        /*
        fetch('<?= BASEURL; ?>/editor/save_draft', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: json
        });
        */
    });

    // Handle Keyboard Delete
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Delete' || e.key === 'Backspace') {
            // Only delete if not editing text
            const activeObject = canvas.getActiveObject();
            if (activeObject && !activeObject.isEditing) {
                deleteActiveObject();
            }
        }
    });
</script>
