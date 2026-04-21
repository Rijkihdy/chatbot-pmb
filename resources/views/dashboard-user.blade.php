
<x-app-layout>
     
   <head>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs" defer></script>
    <title>PMB Fakultas Teknik UNSUR</title>

    <link rel="icon" type="image/jpg" href="{{ asset('images/logo-ft.png') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
      body {
        font-family: 'Montserrat', sans-serif; 
      }
      .hero-overlay {
        background: rgba(0, 0, 0, 0.5);
      }
    </style>
  </head>
       
 <body class="bg-white dark:bg-black text-gray-800 dark:text-gray-100 flex flex-col min-h-screen" style="font-family: 'Montserrat', sans-serif;">

  {{-- MAIN CONTENT --}}
  <main class="flex-1 flex flex-col items-center justify-center text-center px-4 py-12 bg-white dark:bg-black">
    <div class="max-w-5xl w-full space-y-12">
    {{-- TENTANG FAKULTAS TEKNIK --}}
    <div class="flex flex-col lg:flex-row items-center lg:items-start gap-8">
      <div class="lg:w-1/3 w-full flex justify-center">
        <img src="{{ asset('images/logo-ft.png') }}" alt="Logo Fakultas Teknik UNSUR"
            class="w-40 h-auto rounded-lg border-2 border-blue-600" />
      </div>
      <div class="lg:w-2/3 w-full text-left">
        <h1 class="text-3xl lg:text-4xl font-semibold mb-4">
          Fakultas Teknik Universitas Suryakancana
        </h1>
        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
          Fakultas Teknik Universitas Suryakancana (FT UNSUR) merupakan salah satu fakultas
          yang berperan dalam pengembangan ilmu pengetahuan dan teknologi untuk menghasilkan
          lulusan yang kompeten, berdaya saing, dan siap menghadapi tantangan dunia industri
          serta perkembangan teknologi masa depan.
        </p>
      </div>
    </div>


      {{-- VISI & MISI --}}

    <div class="space-y-6">
      <h1 class="text-3xl lg:text-4xl font-semibold">Visi &amp; Misi Fakultas Teknik</h1>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="p-6 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-md">
          <h3 class="text-xl font-semibold mb-4">VISI</h3>
          <p class="leading-relaxed">
           Terwujudnya fakultas yang unggul dalam bidang Ilmu Pengetahuan Teknologi  dan menghasilkan lulusan yang professional serta mampu bersaing di tingkat Global pada tahun 2031.
          </p>
        </div>

        <div class="p-6 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-md">
          <h3 class="text-xl font-semibold mb-4">MISI</h3>
          <ul class="list-disc list-inside space-y-2 leading-relaxed">
            <li>Menyelenggarakan pendidikan dan pengajaran yang terintegrasi dengan keahlian teknologi yang berkualitas, kredibel, dan kompetitif.</li>
            <li>Melakukan penelitian yang memiliki kontribusi bagi perkembangan ilmu pengetahuan dan teknologi.</li>
            <li>Melakukan pengabdian masyarakat yang sesuai dengan kebutuhan.</li>
            <li>Menjalin hubungan kerjasama dengan Perguruan Tinggi, Instansi Pemerintahan, dan swasta baik dalam maupun luar negeri.</li>
          </ul>
        </div>

      </div>
    </div>


      {{-- PENJELASAN TAMBAHAN --}}
      <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
          Melalui program Penerimaan Mahasiswa Baru (PMB), Fakultas Teknik Universitas
          Suryakancana membuka kesempatan bagi generasi muda untuk berkembang
          di bidang rekayasa dan teknologi.
          Mahasiswa akan dibekali pengetahuan teoritis, praktik laboratorium,
          serta wawasan dunia industri sebagai bekal menghadapi tantangan masa depan.
      </p>
    </div>
  </main>

  {{-- CHATBOT --}}
  <div x-data="multimodeChat()" x-init="fetchHistory()" class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-2">
    {{-- Bubble Sambutan Awal --}}
    <div 
      x-show="!isOpen && mode === 'chatbot'"
      x-transition
      x-cloak
      class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-2xl p-4 shadow-lg text-sm max-w-xs"
      style="bottom: 96px; right: 24px;"
    >
      <div class="flex items-start gap-2">
        <span class="text-2xl">👋</span>
        <div>
          <div class="font-semibold text-gray-900 dark:text-gray-100">Selamat Datang!</div>
          <div class="text-gray-700 dark:text-gray-300">Ada yang bisa dibantu mengenai PMB Teknik?<span class="text-2xl">🤖</span></div>
        </div>
      </div>
      <div class="absolute -right-2 bottom-4 w-4 h-4 bg-white dark:bg-gray-900 rotate-45 border-r border-b border-gray-300 dark:border-gray-700"></div>
    </div>

    {{-- Tombol Buka Chatbot --}}
    <button
      x-show="!isOpen && mode === 'chatbot'"
      @click="openChatbotChat()"
      class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg transition-all"
      title="Buka Chatbot"
      style="width: 56px; height: 56px;"
    >
     <span class="material-icons">chat_bubble</span>
    </button>

    {{-- Jendela Chatbot --}}
    <div
      x-show="isOpen"
      x-transition
      x-cloak
      class="w-80 bg-white dark:bg-gray-900 rounded-xl shadow-xl border border-gray-300 dark:border-gray-700 flex flex-col h-[420px] mt-2"
    >
      {{-- Header --}}
      <div class="px-4 py-2 flex justify-between items-center rounded-t-xl"
           :class="mode === 'chatbot' ? 'bg-blue-600 text-white' : 'bg-blue-600 text-white'">
        <template x-if="mode === 'chatbot'">
          <div class="flex items-center gap-12">
            <span class="material-icons">chat</span>
            <span class="font-semibold text-lg">CHATBOT GUIDE</span>
          </div>
        </template>
        <template x-if="mode === 'liveadmin'">
          <div class="flex items-center gap-2">
            <span class="material-icons">support_agent</span>
            <span class="font-semibold text-lg">Chat dengan Admin</span>
          </div>
        </template>
        <button @click="closeChat()" class="text-white focus:outline-none">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M4 10h16v4H4z" />
          </svg>
        </button>
      </div>

      {{-- Content area --}}
      <div class="flex flex-col flex-1 min-h-0">
        {{-- MODE CHATBOT GUIDE --}}
        <template x-if="mode === 'chatbot'">
          <div class="flex flex-col flex-1 min-h-0">
            {{-- Pesan --}}
            <div
              id="chatbotChatContent"
              x-ref="chatbotContainer"
              class="p-4 flex-1 overflow-y-auto space-y-2 text-sm bg-white dark:bg-gray-900 min-h-0"
            >
              <template x-for="(msg, idx) in chatbotMessages" :key="idx">
                <div class="flex" :class="msg.isUser ? 'justify-end' : 'justify-start'">
                  <div
                    class="max-w-xs px-3 py-2 rounded-lg"
                    :class="msg.isUser
                      ? 'bg-blue-600 text-white'
                      : 'bg-gray-200 text-gray-900 dark:bg-gray-700 dark:text-gray-100'"
                  >
                    <p class="text-sm" x-text="msg.text"></p>
                  </div>
                </div>
              </template>
              <template x-if="chatbotMessages.length === 0">
                <div class="flex flex-col gap-2">
                  <div class="flex justify-start mb-2">
                    <span class="mr-2 self-start text-xl">🤖</span>
                    <div class="bg-gray-200 text-gray-900 dark:bg-gray-700 dark:text-gray-100 p-2 rounded-lg max-w-xs">
                      Hallo, ada yang ingin Anda tanyakan?
                    </div>
                  </div>
                  <div class="flex justify-start mb-2">
                    <span class="mr-2 self-start text-xl">🤖</span>
                    <div class="bg-gray-200 text-gray-900 dark:bg-gray-700 dark:text-gray-100 p-2 rounded-lg max-w-xs">
                      Gunakan navigasi untuk fitur lanjut!
                    </div>
                  </div>
                </div>
              </template>
            </div>

            {{-- Navigasi --}}
            <div class="px-4 pb-2 flex space-x-3">
              <button
                type="button"
                @click="showPendaftaran()"
                class="flex-1 py-2 bg-yellow-200 text-blue-800 rounded-lg hover:bg-yellow-300 text-sm font-medium border-2 border-yellow-400 transition-all"
              >
                Informasi Pendaftaran
              </button>
              <button
                type="button"
                @click="switchToAdmin()"
                class="flex-1 py-2 bg-yellow-200 text-blue-800 rounded-lg hover:bg-yellow-300 text-sm font-medium border-2 border-yellow-400 transition-all"
              >
                Live Chat Admin
              </button>
            </div>

            {{-- Input --}}
            <div class="border-t border-gray-200 p-4">
              <form @submit.prevent="sendChatbot()">
                <div class="flex space-x-2">
                  <input
                    type="text"
                    x-model="chatbotQuestion"
                    placeholder="Ketik pertanyaan..."
                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white"
                    required
                    autocomplete="off"
                  />
                  <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg disabled:opacity-50 transition"
                    :disabled="!chatbotQuestion.trim()"
                  >
                    <span class="material-icons">send</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </template>

        {{-- MODE LIVE CHAT ADMIN --}}
        <template x-if="mode === 'liveadmin'">
          <div class="flex flex-col h-full p-6 overflow-hidden">
            <!-- DAFTAR PESAN -->
            <div
              id="adminChatContent"
              x-ref="adminContainer"
              :class="`p-4 flex-1 ${
                sessionAdmin && sessionAdmin.status === 'active'
                  ? 'overflow-y-auto'
                  : 'overflow-hidden'
              } space-y-2 bg-white dark:bg-gray-900 min-h-0`"
            >
              <!-- Jika belum ada sesi -->
              <template x-if="!sessionAdmin">
                <div class="flex flex-col items-center justify-center h-full text-center">
                  <span class="text-gray-600 dark:text-gray-400">
                    Tekan "Hubungi Admin" untuk memulai.
                  </span>
                </div>
              </template>

              <!-- Jika status = waiting -->
              <template x-if="sessionAdmin && sessionAdmin.status === 'waiting'">
                <div class="flex flex-col items-center justify-center h-full text-center">
                  <svg class="w-12 h-12 text-yellow-500 animate-pulse mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />
                  </svg>
                  <h4 class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Dalam Antrian</h4>
                  <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">
                    Mohon tunggu, Anda sedang dalam antrian. Admin akan segera membantu.
                  </p>
                  <button
                    @click="endAdminSession()"
                    class="text-red-600 hover:text-red-700 text-sm transition"
                  >
                    Batalkan
                  </button>
                </div>
              </template>

              <!-- Jika status = active -->
              <template x-if="sessionAdmin && sessionAdmin.status === 'active'">
                <template x-for="(msg, idx) in adminMessages" :key="msg.id">
                  <div
                    class="flex w-full mb-2"
                    :class="msg.sender_id === 1 ? 'justify-end' : 'justify-start'"
                  >
                    <div
                      class="px-4 py-2 rounded-2xl shadow max-w-xs md:max-w-md break-words"
                      :class="[
                        msg.sender_id === 1
                          ? 'bg-blue-600 text-white rounded-br-none'
                          : 'bg-gray-200 text-gray-900 dark:bg-gray-700 dark:text-gray-100 rounded-bl-none'
                      ]"
                    >
                      <p class="text-sm" x-text="msg.message"></p>
                      <p class="text-xs mt-1 text-right opacity-70" x-text="formatTime(msg.created_at)"></p>
                    </div>
                  </div>
                </template>
              </template>
            </div>

            <!-- FORM INPUT JIKA STATUS ACTIVE -->
            <div x-show="sessionAdmin && sessionAdmin.status === 'active'" class="border-t border-gray-200 p-4">
              <div class="flex space-x-2 items-center">
              
                <input
                  type="text"
                  x-model="newAdminMessage"
                  @keydown.enter.prevent="sendAdminMessage()"
                  placeholder="Ketik pesan..."
                  class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white"
                />

                <button
                  type="button"
                  @click="sendAdminMessage()"
                  class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg transition flex items-center justify-center"
                >
                  <span class="material-icons">send</span>
                </button>
              </div>

              <!-- TOMBOL AKHIRI SESI -->
              <button
                @click="endAdminSession()"
                class="w-full mt-2 text-red-600 hover:text-red-700 text-sm transition"
              >
                Akhiri Sesi Admin
              </button>
            </div>

            <!-- TOMBOL MULAI JIKA BELUM ADA SESI -->
            <div
              class="flex-1 flex flex-col items-center justify-center p-6 text-center"
              x-show="!sessionAdmin"
            >
              <svg
                class="w-12 h-12 text-blue-600 mb-4"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m-3-4v4" />
              </svg>
              <h4 class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Live Chat Admin</h4>
              <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">
                Admin akan melayani Anda secara langsung.
              </p>
              <button
                @click="startAdminChat()"
                :disabled="isAdminLoading"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg disabled:opacity-50 transition"
              >
                <span x-show="!isAdminLoading">Hubungi Admin</span>
                <span x-show="isAdminLoading">Menunggu…</span>
              </button>
            </div>

          </div>
        </template>
      </div>
    </div>
  </div>


  <script>
    function multimodeChat() {
      return {
        mode: 'chatbot',
        isOpen: false,
        chatbotMessages: [],
        chatbotQuestion: '',
        
        //BAGIAN LIVE ADMIN 
        sessionAdmin: null,
        adminMessages: [],
        newAdminMessage: '',

        isAdminLoading: false,
        pollingInterval: null,

      
        // FETCH HISTORY (Mode chatbot)
        fetchHistory() {
          fetch("{{ route('chatbot.history') }}", {
            method: 'GET',
            credentials: 'same-origin'
          })
          .then(res => {
            if (!res.ok) throw new Error("HTTP " + res.status);
            return res.json();
          })
          .then(data => {
            let arr = [];
            data.history.forEach(item => {
              arr.push({ text: item.question, isUser: true });
              arr.push({ text: item.answer, isUser: false });
            });
            this.chatbotMessages = arr;
            if (arr.length > 0) {
              this.isOpen = true;
              this.mode = 'chatbot';
              this.$nextTick(() => {
                if (this.$refs.chatbotContainer) {
                  this.$refs.chatbotContainer.scrollTop = this.$refs.chatbotContainer.scrollHeight;
                }
              });
            }
          })
          .catch(err => console.error("Gagal memuat history chat:", err));
        },

        openChatbotChat() {
          this.isOpen = true;
          this.mode = 'chatbot';
          this.$nextTick(() => {
            if (this.$refs.chatbotContainer) {
              this.$refs.chatbotContainer.scrollTop = this.$refs.chatbotContainer.scrollHeight;
            }
          });
        },

        async sendChatbot() {
          if (!this.chatbotQuestion.trim()) return;
          this.chatbotMessages.push({ text: this.chatbotQuestion, isUser: true });
          let userQ = this.chatbotQuestion;
          this.chatbotQuestion = '';
          this.$nextTick(() => {
            if (this.$refs.chatbotContainer) {
              this.$refs.chatbotContainer.scrollTop = this.$refs.chatbotContainer.scrollHeight;
            }
          });
          try {
            let res = await fetch("{{ url('/chatbot/query') }}", {
              method: 'POST',
              credentials: 'same-origin',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              body: JSON.stringify({ question: userQ })
            });
            let data = await res.json();
            let answer = data.answer || 'Maaf, saya tidak mengerti.';
            this.chatbotMessages.push({ text: answer, isUser: false });
          } catch (err) {
            console.error(err);
            this.chatbotMessages.push({ text: 'Terjadi kesalahan, coba lagi nanti.', isUser: false });
          } finally {
            this.$nextTick(() => {
              if (this.$refs.chatbotContainer) {
                this.$refs.chatbotContainer.scrollTop = this.$refs.chatbotContainer.scrollHeight;
              }
            });
          }
        },

        showPendaftaran() {
          window.location.href = 'https://pmb.unsur.ac.id/';
        },

        switchToAdmin() {
          this.isOpen = true;
          this.mode = 'liveadmin';
          this.$nextTick(() => {
            if (this.$refs.adminContainer) {
              this.$refs.adminContainer.scrollTop = this.$refs.adminContainer.scrollHeight;
            }
          });
        },


        // START CHAT
        async startAdminChat() {
          if (this.isAdminLoading) return;
          this.isAdminLoading = true;
          try {
            let res = await fetch("{{ url('/live-chat/start') }}", {
              method: 'POST',
              credentials: 'same-origin',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
            });
            if (!res.ok) throw new Error("Gagal membuat sesi live chat");
            let data = await res.json();
            this.sessionAdmin = data.session;
            this.adminMessages = [];
            this.newAdminMessage = '';
            if (this.pollingInterval) clearInterval(this.pollingInterval);
            this.pollingInterval = setInterval(() => this.fetchAdminSession(), 3000);
          } catch (error) {
            console.error(error);
            alert("Gagal memulai live chat admin.");
          } finally {
            this.isAdminLoading = false;
          }
        },

        
        // FETCH ADMIN SESSION STATUS
        async fetchAdminSession() {
          try {
            let res = await fetch("{{ url('/live-chat/check-session') }}", {
              method: 'GET',
              credentials: 'same-origin',
            });
            if (!res.ok) throw new Error("Gagal ambil sesi live chat");
            let data = await res.json();
            if (data.session) {
              this.sessionAdmin = data.session;
              if (this.sessionAdmin.status === 'waiting' || this.sessionAdmin.status === 'active') {
                if (this.pollingInterval) clearInterval(this.pollingInterval);
                this.pollingInterval = setInterval(() => this.fetchAdminMessages(), 3000);
              }
            }
          } catch (error) {
            console.error(error);
          }
        },

 
        // FETCH ADMIN MESSAGES
        async fetchAdminMessages() {
          if (!this.sessionAdmin) return;
          try {
            let res = await fetch(`{{ url('/live-chat') }}/${this.sessionAdmin.id}/messages`, {
              method: 'GET',
              credentials: 'same-origin',
            });
            if (!res.ok) throw new Error("Gagal ambil pesan live chat");
            let data = await res.json();
            this.adminMessages = data.messages || [];
            if (data.sessionStatus && data.sessionStatus !== this.sessionAdmin.status) {
              this.sessionAdmin.status = data.sessionStatus;
            }
            this.$nextTick(() => {
              if (this.$refs.adminContainer) {
                this.$refs.adminContainer.scrollTop = this.$refs.adminContainer.scrollHeight;
              }
            });
          } catch (error) {
            console.error(error);
          }
        },

  
        // SEND ADMIN MESSAGE 
        async sendAdminMessage() {
       
          if (!this.newAdminMessage.trim() || !this.sessionAdmin || this.sessionAdmin.status !== 'active') {
            return;
          }

          // Buat bubble sementara
          let messageTemp = {
            id: 'temp-' + Date.now(),
            sender_id: 1, // ganti dengan admin_id sebenarya
            message: this.newAdminMessage.trim(),
            created_at: new Date().toISOString(),
            isTemporary: true,
          };
          this.adminMessages.push(messageTemp);

          // Simpan teks & reset input
          let teks = this.newAdminMessage.trim();
          this.newAdminMessage = '';

          try {
            let res = await fetch(`{{ url('/live-chat') }}/${this.sessionAdmin.id}/message`, {
              method: 'POST',
              credentials: 'same-origin',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              },
              body: JSON.stringify({ message: teks })
            });
            if (!res.ok) throw new Error("Gagal mengirim pesan");
            let data = await res.json();

            // Ganti bubble sementara dengan data final
            this.adminMessages = this.adminMessages.filter(msg => !msg.isTemporary);
            this.adminMessages.push({
              id: data.message.id,
              sender_id: data.message.sender_id,
              message: data.message.message,
              created_at: data.message.created_at,
            });
          } catch (error) {
            console.error(error);
            alert("Gagal mengirim pesan.");
            this.adminMessages = this.adminMessages.filter(msg => !msg.isTemporary);
          } finally {
            // Scroll ke paling bawah
            this.$nextTick(() => {
              if (this.$refs.adminContainer) {
                this.$refs.adminContainer.scrollTop = this.$refs.adminContainer.scrollHeight;
              }
            });
          }
        },

        // END SESSION
        async endAdminSession() {
          if (!this.sessionAdmin) return;
          try {
            let res = await fetch(`{{ url('/live-chat') }}/${this.sessionAdmin.id}/end`, {
              method: 'POST',
              credentials: 'same-origin',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
            });
            if (!res.ok) throw new Error("Gagal mengakhiri sesi");
            this.sessionAdmin = null;
            this.adminMessages = [];
            this.newAdminMessage = '';
            if (this.pollingInterval) {
              clearInterval(this.pollingInterval);
              this.pollingInterval = null;
            }
            this.mode = 'fillah';
          } catch (error) {
            console.error(error);
            alert("Gagal mengakhiri sesi.");
          }
        },

     
        // CLOSE CHAT
        closeChat() {
          if (this.mode === 'fillah') {
            this.isOpen = false;
          } else if (this.mode === 'liveadmin') {
            this.endAdminSession();
            this.mode = 'fillah';
          }
        },

     
        // FORMAT WAKTU
        formatTime(isoString) {
          let date = new Date(isoString);
          return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        },

     
      };
    }
  </script>

</body>
</x-app-layout>
