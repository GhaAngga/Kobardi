<div class="container  mt-4" x-data="products()" x-init="init()">
    <div class="headlineProduk text-center " style="width: 25%;">
        <h1>- <?= $headlineProduk ?> -</h1>
        <span class="font-monospace">Gaperlu bingung pilih kelapa buat masakanmu, tinggal pilih langsung pesan. Ga ada ? kami siap bantu!</span>
    </div>
    <!-- ul yang ada di halaman produk -->
    <ul class="containerCardProduct mt-3">
        <template x-for="(item, index) in produk" :key="index">
            <li class="cardProduct" @click="selectItem(item)">
                <img :src="'<?= base_url('uploads/products/') ?>' + item.foto_produk" :alt="item.nama_produk" class="thumbnailProduct">

                <div class="bodyCardProduct text-center p-2 mt-2">

                    <p x-text="item.nama_produk"></p>
                    <h6 class="mb-1" x-text="formatRupiah(item.harga)"></h6>
                    <a
                        href="#"
                        class="listButton"
                        @click.prevent="
  event.stopPropagation();
  console.log('Stok:', item.stok);
  if (parseInt(item.stok) > 0) { 
    addToCart(item);
  } else { 
    window.dispatchEvent(new CustomEvent('toast', { detail: 'Maaf, stok habis, tidak dapat ditambahkan ke keranjang untuk sementara.' }));
  }
"

                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Masuk Keranjang">
                        <!-- :title="item.stok > 0 ? 'Masuk Keranjang' : 'Stok habis, tidak bisa ditambahkan'"> -->
                        <!-- Icon keranjang -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-bag">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M6.331 8h11.339a2 2 0 0 1 1.977 2.304l-1.255 8.152a3 3 0 0 1 -2.966 2.544h-6.852a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304z" />
                            <path d="M9 11v-5a3 3 0 0 1 6 0v5" />
                        </svg>
                    </a>


                    <a href="#" class="listButton" data-bs-toggle="tooltip" data-bs-placement="top" title="Info Detail" @click.prevent="
               event.stopPropagation();
  selectedItem = item;
  Alpine.nextTick(() => {
    new bootstrap.Modal(document.getElementById('modalDetail')).show();
  });
            ">
                        <!-- Icon detail -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                        </svg>
                    </a>
                </div>
            </li>
        </template>
    </ul>


    <!-- Modal -->
    <div style="display: none;" @click.away="selectedItem = null" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" x-transition class="modal fade" id="modalDetail">

        <!-- <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable w-100 w-md-auto"> -->
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable mx-auto px-2 px-md-0" style="max-width: 600px;">


            <div class="modal-content border">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Produk</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start px-3 px-md-4">

                    <table>
                        <!-- <tr>
                     <img
                        x-show="selectedItem"
                        :src="selectedItem ? '<?= base_url('uploads/products/') ?>' + selectedItem.foto_produk : ''"
                        :alt="selectedItem ? selectedItem.nama_produk : ''" class="imgCardProduct mb-2 rounded" />

                  </tr> -->
                        <div class="text-center mb-3">
                            <img
                                x-show="selectedItem"
                                :src="selectedItem ? '<?= base_url('uploads/products/') ?>' + selectedItem.foto_produk : ''"
                                :alt="selectedItem ? selectedItem.nama_produk : ''"
                                class="img-fluid rounded mx-auto d-block" />
                        </div>

                        <tr>
                            <th class="pe-2">Produk </th>
                            <th>:</th>
                            <td class="px-3 fst-italic" x-text="selectedItem ? selectedItem.nama_produk : ''"></td>
                        </tr>
                        <tr>
                            <th class="pe-2">Kategori</th>
                            <th>:</th>
                            <td class="px-3 fst-italic" x-text="selectedItem ? selectedItem.kategori : ''"></td>
                        </tr>
                        <tr>
                            <th class="pe-2">Satuan</th>
                            <th>:</th>
                            <td class="px-3 fst-italic" x-text="selectedItem ? selectedItem.satuan : ''"></td>
                        </tr>
                        <tr>
                            <th class="pe-2">Harga</th>
                            <th>:</th>
                            <td class="px-3 fst-italic" x-text="selectedItem ? selectedItem.harga : ''"></td>
                        </tr>
                        <tr>
                            <th class="pe-2">Keterangan</th>
                            <th>:</th>
                            <td class="px-3 fst-italic" x-text="selectedItem ? selectedItem.keterangan : ''"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer d-flex justify-content-between px-3 px-md-4">
                    <div class="leftModalFooter d-flex gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-alert-hexagon">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M10.425 1.414a3.33 3.33 0 0 1 3.026 -.097l.19 .097l6.775 3.995l.096 .063l.092 .077l.107 .075a3.224 3.224 0 0 1 1.266 2.188l.018 .202l.005 .204v7.284c0 1.106 -.57 2.129 -1.454 2.693l-.17 .1l-6.803 4.302c-.918 .504 -2.019 .535 -3.004 .068l-.196 -.1l-6.695 -4.237a3.225 3.225 0 0 1 -1.671 -2.619l-.007 -.207v-7.285c0 -1.106 .57 -2.128 1.476 -2.705l6.95 -4.098zm1.585 13.586l-.127 .007a1 1 0 0 0 0 1.986l.117 .007l.127 -.007a1 1 0 0 0 0 -1.986l-.117 -.007zm-.01 -8a1 1 0 0 0 -.993 .883l-.007 .117v4l.007 .117a1 1 0 0 0 1.986 0l.007 -.117v-4l-.007 -.117a1 1 0 0 0 -.993 -.883z" />
                        </svg>
                        <p
                            class="fst-italic"
                            :class="selectedItem && getAvailableStock(selectedItem) == 0 ? 'text-danger' : ''"
                            x-text="selectedItem 
      ? (getAvailableStock(selectedItem) == 0 
          ? 'stok belum tersedia saat ini' 
          : getAvailableStock(selectedItem) + ' stok yang tersedia') 
      : ''">
                        </p>



                        <!-- <p
                     class="fst-italic"
                     :class="selectedItem.stok == 0 ? 'text-danger' : ''"
                     x-text="selectedItem.stok == 0 
    ? 'stok belum tersedia saat ini' 
    : selectedItem.stok + ' stok yang tersedia'">
                  </p> -->
                    </div>


                    <!-- Tombol keranjang di dalam modal -->
                    <button
                        type="button"
                        class="btn btn-secondary"
                        @click.prevent="
   const stokAsli = parseInt(selectedItem.stok);
    const stokTersedia = getAvailableStock(selectedItem);

    if (stokAsli === 0) {
      // 1. Kalau stok dari database memang kosong
      window.dispatchEvent(new CustomEvent('toast', {
        detail: 'Maaf, stok habis dan tidak dapat ditambahkan ke keranjang untuk sementara.'
      }));
    } else if (stokTersedia <= 0) {
      // 2. Kalau stok sudah dimasukkan ke keranjang semua
      window.dispatchEvent(new CustomEvent('toast', {
        detail: 'Produk dalam keranjang sudah sesuai dengan stok yang tersedia.'
      }));
    } else {
      // 3. Masih bisa ditambahkan
      addToCart(selectedItem);
    }
  ">
                        <!-- Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-bag">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M6.331 8h11.339a2 2 0 0 1 1.977 2.304l-1.255 8.152a3 3 0 0 1 -2.966 2.544h-6.852a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304z" />
                            <path d="M9 11v-5a3 3 0 0 1 6 0v5" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- back-button -->
    <div class="mb-4" style="margin-top: -52px;">
        <a href="<?= site_url('#produk') ?>" class="btnUi learn-more ">
            <span class="circle" aria-hidden="true">
                <span class="icon arrow"></span>
            </span>
            <span class="button-text">Kembali</span>
        </a>
    </div>
</div>




<!-- Chat Box -->
<button id="chat-button"><strong>?</strong></button>
<div id="chat-box">
    <div id="chat-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>Asisten Kite</span>

        <button onclick="toggleChat()" class="bg-transparent text-white border-0 p-0 m-0 shadow-none focus-outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-minus">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                <path d="M9 12l6 0" />
            </svg>
        </button>
    </div>

    <div id="chat-body"></div>

    <div id="chat-quick">
        <!-- <button onclick="sendQuickQuestion('Berapa harga kelapa muda?')">💰 Harga</button> -->
        <button onclick="sendQuickQuestion('Masih ada stok?')">Stok Tersedia?</button>
        <button onclick="sendQuickQuestion('Jam buka toko?')">Jam Buka?</button>
        <button onclick="sendQuickQuestion('Lokasinya di mana?')">Lokasi?</button>
        <button onclick="sendQuickQuestion('Ada bebas ongkir?')">Bebas Ongkir?</button>
        <!-- <button onclick="sendQuickQuestion('Biaya ongkir di atas 2 km?')">Biaya Ongkir di atas 2km?</button> -->
        <button onclick="sendQuickQuestion('Bisa kirim ke mana aja?')">Kirim ke Mana Aja?</button>
        <button onclick="sendQuickQuestion('metode pembayarannya apa aja?')">Metode pembayaran?</button>
        <button onclick="sendQuickQuestion('kalo pesanan saya tidak sesuai?')">pesanan tidak sesuai?</button>
    </div>

    <div id="chat-input">
        <!-- <input type="textarea" id="chat-message" placeholder="Tulis pertanyaan..."> -->
        <textarea id="chat-message" placeholder="Tulis pertanyaan..." rows="2" style="resize:none; width: 100%;"></textarea>

        <button onclick="sendMessage()">➤</button>
    </div>
</div>

<!-- chatbot -->


<!-- script di halaman produk -->
<script>
    const chatBox = document.getElementById("chat-box");
    const chatButton = document.getElementById("chat-button");
    let lastUserMessage = "";

    // Toggle dari tombol bulat & tombol tutup (X)
    function toggleChat() {
        chatBox.classList.toggle("show");
    }

    chatButton.addEventListener("click", toggleChat);

    function appendMessage(type, text) {
        const msg = document.createElement("div");
        msg.className = type;
        msg.innerHTML = `<div>${text}</div>`;

        document.getElementById("chat-body").appendChild(msg);
        document.getElementById("chat-body").scrollTop = document.getElementById("chat-body").scrollHeight;
    }

    function sendMessage() {
        const input = document.getElementById("chat-message");
        const message = input.value.trim();
        if (!message) return;
        appendMessage("user", message);
        lastUserMessage = message;
        input.value = "";

        fetch("/chatbot/send", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "message=" + encodeURIComponent(message)
            })
            .then(res => res.json())
            .then(data => {
                appendMessage("bot", data.reply);

                if (data.unknown) {
                    const waLink = "https://wa.me/628976313880?text=" + encodeURIComponent(
                        "Halo Admin, saya sebelumnya menanyakan: '" + lastUserMessage + "' tapi bot tidak bisa menjawab. Mohon bantuannya ya."
                    );
                    appendMessage("bot", `<a href="${waLink}" target="_blank" style="color:green;">👉 Kirim ke Admin via WhatsApp</a>`);
                }
            });
    }

    function sendQuickQuestion(text) {
        document.getElementById("chat-message").value = text;
        sendMessage();
    }
    // Tutup chat box kalau klik di luar chat-box dan chat-button
    document.addEventListener("click", function(event) {
        const isClickInsideBox = chatBox.contains(event.target);
        const isClickOnButton = chatButton.contains(event.target);

        if (!isClickInsideBox && !isClickOnButton) {
            chatBox.classList.remove("show");
        }
    });
    document.getElementById("chat-message").addEventListener("keydown", function(event) {
        if (event.key === "Enter") {
            event.preventDefault(); // cegah newline jika ada
            sendMessage();
        }


    });
    // fungsi chatbot




    // Fungsi untuk memformat angka ke format Rupiah
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
        }).format(angka);
    }
    // Menghasilkan data produk PHP ke dalam variabel JavaScript
    window.produkData = <?= json_encode($produk) ?>;
</script>