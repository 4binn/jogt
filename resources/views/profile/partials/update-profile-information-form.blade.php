<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form id="profileUpdateForm" method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Picture Upload Section -->
        <div x-data="{ 
            imageUrl: '{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : '' }}',
            photoRemoved: false,
            updatePreview(event) {
                const file = event.target.files[0];
                if (file) {
                    this.photoRemoved = false;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imageUrl = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            },
            removePhoto() {
                this.imageUrl = '';
                this.photoRemoved = true;
                document.getElementById('profile_picture').value = '';
            }
        }" class="bg-slate-50/50 p-4 rounded-xl border border-slate-100">
            <x-input-label :value="__('Foto Profil')" class="mb-3" />
            
            <div class="flex flex-col sm:flex-row items-center gap-4">
                <!-- Avatar Preview -->
                <div class="relative w-20 h-20 rounded-full overflow-hidden border-2 border-slate-200 shadow-sm bg-slate-100 flex items-center justify-center shrink-0">
                    <template x-if="imageUrl">
                        <img :src="imageUrl" class="w-full h-full object-cover" alt="Foto Profil">
                    </template>
                    <template x-if="!imageUrl">
                        <div class="w-full h-full bg-[#2563eb] text-white flex items-center justify-center font-bold text-2xl">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    </template>
                </div>
                
                <!-- Controls -->
                <div class="flex-1 space-y-2 text-center sm:text-left w-full sm:w-auto">
                    <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                        <label for="profile_picture" class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-xl font-bold text-[11px] text-slate-700 uppercase tracking-wider shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#2563eb] focus:ring-offset-2 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ __('Pilih Foto') }}
                        </label>
                        <input type="file" id="profile_picture" name="profile_picture" class="hidden" accept="image/*" @change="updatePreview($event)">
                        
                        <button type="button" x-show="imageUrl" @click="removePhoto()" class="inline-flex items-center px-4 py-2 bg-red-50 border border-red-100 rounded-xl font-bold text-[11px] text-red-600 uppercase tracking-wider shadow-sm hover:bg-red-100/50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            {{ __('Hapus Foto') }}
                        </button>
                    </div>
                    
                    <input type="hidden" name="remove_profile_picture" :value="photoRemoved ? '1' : '0'">
                    <p class="text-[11px] text-slate-400">PNG, JPG, JPEG, atau GIF. Ukuran maksimum file 2MB.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('profile_picture')" />
                </div>
            </div>
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Template Tanda Tangan -->
        <div class="bg-slate-50/50 p-4 rounded-xl border border-slate-100 mt-6" 
             x-data="{ 
                hasTemplate: {{ $user->signature_template ? 'true' : 'false' }},
                removed: false,
                removeTemplate() {
                    this.hasTemplate = false;
                    this.removed = true;
                    document.getElementById('remove_signature_template').value = '1';
                },
                cancelChange() {
                    this.hasTemplate = true;
                    this.removed = false;
                    document.getElementById('remove_signature_template').value = '0';
                    document.getElementById('profileSigData').value = '';
                }
             }">
            <x-input-label :value="__('Template Tanda Tangan')" class="mb-3" />
            
            <!-- Preview Tanda Tangan yang Ada -->
            <div x-show="hasTemplate" class="flex flex-col sm:flex-row items-center gap-4">
                <div class="border border-slate-200 rounded-lg p-2 bg-white flex items-center justify-center shrink-0 w-48 h-24">
                    @if($user->signature_template)
                        <img src="{{ $user->signature_template }}" alt="Template TTD" class="max-h-full max-w-full object-contain">
                    @endif
                </div>
                <div class="flex flex-col gap-2">
                    <button type="button" @click="removeTemplate()" class="inline-flex items-center px-4 py-2 bg-red-50 border border-red-100 rounded-xl font-bold text-[11px] text-red-600 uppercase tracking-wider shadow-sm hover:bg-red-100/50 focus:outline-none transition">
                        {{ __('Hapus Template') }}
                    </button>
                </div>
            </div>
            
            <!-- Canvas untuk menggambar baru -->
            <div x-show="!hasTemplate" class="space-y-3">
                <div class="relative w-full max-w-[320px] h-[150px] border border-slate-300 rounded-lg bg-white overflow-hidden shadow-inner">
                    <canvas id="profileSigCanvas" class="w-full h-full cursor-crosshair"></canvas>
                    <div id="profileSigHint" class="absolute inset-0 flex items-center justify-center text-slate-400 text-xs pointer-events-none select-none">
                        Tanda tangani di sini
                    </div>
                </div>
                
                <div class="flex gap-2">
                    <button type="button" id="profileClearBtn" class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-300 rounded-lg font-semibold text-xs text-slate-700 hover:bg-slate-50 focus:outline-none transition">
                        {{ __('Bersihkan') }}
                    </button>
                    <div x-show="removed">
                        <button type="button" @click="cancelChange()" class="inline-flex items-center px-3 py-1.5 bg-slate-100 border border-slate-200 rounded-lg font-semibold text-xs text-slate-700 hover:bg-slate-200 focus:outline-none transition">
                            {{ __('Batal') }}
                        </button>
                    </div>
                </div>
            </div>
            
            <input type="hidden" name="signature_template" id="profileSigData">
            <input type="hidden" name="remove_signature_template" id="remove_signature_template" value="0">
            <p class="text-[11px] text-slate-400 mt-2">Template ini akan digunakan otomatis ketika melakukan persetujuan (approval) Job Order.</p>
        </div>

        <div class="flex items-center gap-4 mt-6">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

@push('scripts')
<script>
(function () {
    var canvas   = document.getElementById('profileSigCanvas');
    var hint     = document.getElementById('profileSigHint');
    var clearBtn = document.getElementById('profileClearBtn');
    var form     = document.getElementById('profileUpdateForm');
    var sigInput = document.getElementById('profileSigData');

    if (!canvas) return;

    var ctx     = canvas.getContext('2d');
    var drawing = false;
    var hasSig  = false;

    // Resize canvas properly
    function resizeCanvas() {
        var rect = canvas.getBoundingClientRect();
        var dpr  = window.devicePixelRatio || 1;
        canvas.width  = rect.width  * dpr;
        canvas.height = rect.height * dpr;
        ctx.scale(dpr, dpr);
        ctx.strokeStyle = '#1e293b';
        ctx.lineWidth   = 2.5;
        ctx.lineCap     = 'round';
        ctx.lineJoin    = 'round';
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    function getPos(e) {
        var rect = canvas.getBoundingClientRect();
        var src  = e.touches ? e.touches[0] : e;
        return { x: src.clientX - rect.left, y: src.clientY - rect.top };
    }

    // Mouse events
    canvas.addEventListener('mousedown', function (e) {
        drawing = true;
        var p = getPos(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
    });
    canvas.addEventListener('mousemove', function (e) {
        if (!drawing) return;
        var p = getPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        hasSig = true;
        if (hint) hint.style.display = 'none';
    });
    canvas.addEventListener('mouseup',    function () { drawing = false; });
    canvas.addEventListener('mouseleave', function () { drawing = false; });

    // Touch events
    canvas.addEventListener('touchstart', function (e) {
        e.preventDefault();
        drawing = true;
        var p = getPos(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
    }, { passive: false });
    canvas.addEventListener('touchmove', function (e) {
        e.preventDefault();
        if (!drawing) return;
        var p = getPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        hasSig = true;
        if (hint) hint.style.display = 'none';
    }, { passive: false });
    canvas.addEventListener('touchend', function () { drawing = false; });

    // Clear Button
    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasSig = false;
            if (hint) hint.style.removeProperty('display');
            if (sigInput) sigInput.value = '';
        });
    }

    // Inject signature template on form submit if drawn
    if (form) {
        form.addEventListener('submit', function (e) {
            // Only set value if canvas has signature
            if (hasSig && sigInput) {
                sigInput.value = canvas.toDataURL('image/png');
            }
        });
    }
})();
</script>
@endpush
