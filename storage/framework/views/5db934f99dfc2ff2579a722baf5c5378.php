<?php # [BlazeVersion]:{v3} ?>
<section class="w-full">
    <?php echo $__env->make('partials.settings-heading', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['class' => 'sr-only']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>
        <?php echo e(__('Passkey settings')); ?>

    <?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['class' => 'sr-only'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>

    <?php if (isset($component)) { $__componentOriginal951a5936e8413b65cd052beecc1fba57 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal951a5936e8413b65cd052beecc1fba57 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.settings.layout','data' => ['heading' => __('Passkey'),'subheading' => __('Manage passkeys for passwordless login')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('settings.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Passkey')),'subheading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Manage passkeys for passwordless login'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div class="space-y-6">

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                <div class="p-3 rounded-lg bg-green-100 text-green-700 text-sm text-center dark:bg-green-900/30 dark:text-green-400">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- ===== KOLOM KIRI ===== -->
                <div class="flex flex-col gap-6">
                    
                    
                    <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'space-y-3 !p-6 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                        <div class="flex items-start gap-3">
                            <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'shield-check', 'class' => 'mt-1 size-6 text-green-600 shrink-0']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'shield-check','class' => 'mt-1 size-6 text-green-600 shrink-0']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'shield-check', 'class' => 'mt-1 size-6 text-green-600 shrink-0'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                            <div class="space-y-1">
                                <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>
                                    <?php echo e(__('Secure Login')); ?>

                                <?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                                <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = []; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                    <?php echo e(__('Gunakan passkey untuk login tanpa perlu memasukkan NIK dan password. Autentikasi dapat menggunakan sidik jari, pengenalan wajah, atau PIN perangkat.')); ?>

                                <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, [], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>
                            </div>
                        </div>
                    <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'space-y-3 !p-6 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

                    
                    <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'space-y-5 !p-6 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                        <div>
                            <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>
                                <?php echo e(__('Register New Passkey')); ?>

                            <?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                            <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'mt-1']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                <?php echo e(__('Daftarkan perangkat baru untuk akun Anda.')); ?>

                            <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'mt-1'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>
                        </div>

                        <?php if (!function_exists('_097d090efcd4e6e44e8bb88ba22bb3be')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php'); } ?>
<?php $__componentData = ['id' => 'passkey-name','label' => __('Passkey Name'),'placeholder' => 'Contoh: Laptop Kantor','value' => 'Perangkat Saya']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _097d090efcd4e6e44e8bb88ba22bb3be($__blaze, $__componentData, ['id' => 'passkey-name', 'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['label']), 'placeholder' => 'Contoh: Laptop Kantor', 'value' => 'Perangkat Saya'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

                        <div
                            x-data="{
                                busy: false,
                                message: '',
                                isError: false,
                                async register() {
                                    if (!window.registerPasskey) {
                                        this.message = 'Passkey module belum siap. Coba refresh halaman.';
                                        this.isError = true;
                                        return;
                                    }
                                    this.busy = true;
                                    this.message = '';
                                    try {
                                        const name = document.getElementById('passkey-name').value.trim() || 'Perangkat Saya';
                                        await window.registerPasskey(name);
                                        this.message = 'Passkey berhasil didaftarkan.';
                                        this.isError = false;
                                        setTimeout(() => window.location.reload(), 800);
                                    } catch (e) {
                                        console.error(e);
                                        this.message = e?.message || 'Pendaftaran passkey gagal atau dibatalkan.';
                                        this.isError = true;
                                    } finally {
                                        this.busy = false;
                                    }
                                }
                            }"
                        >
                            <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['type' => 'button','variant' => 'primary','icon' => 'finger-print','xOn:click' => 'register()','xBind:disabled' => 'busy']; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?>
                                <?php echo e(__('Register Passkey')); ?>

                            <?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['type' => 'button', 'variant' => 'primary', 'icon' => 'finger-print', 'x-on:click' => 'register()', 'x-bind:disabled' => 'busy'], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>

                            <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php $__componentData = ['xShow' => 'message','xText' => 'message','xBind:class' => 'isError ? \'text-red-600 mt-3\' : \'text-green-600 mt-3\'']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__componentData, ['x-show' => 'message', 'x-text' => 'message', 'x-bind:class' => 'isError ? \'text-red-600 mt-3\' : \'text-green-600 mt-3\''], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
                        </div>
                    <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'space-y-5 !p-6 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

                </div>

                <!-- ===== KOLOM KANAN ===== -->
                <div class="h-full">
                    
                    
                    <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => 'space-y-5 h-full !p-6 shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
                        <div>
                            <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>
                                <?php echo e(__('Registered Passkeys')); ?>

                            <?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                            <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'mt-1']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                <?php echo e(__('Daftar passkey yang terhubung dengan akun Anda.')); ?>

                            <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'mt-1'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>
                        </div>

                        <?php
                            $passkeys = auth()->user()->passkeys()->latest()->get();
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $passkeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $passkey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div
                                <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'passkey-'.e($passkey->id).''; ?>wire:key="passkey-<?php echo e($passkey->id); ?>"
                                class="flex flex-col gap-4 border-t border-zinc-200 pt-4 first:border-t-0 first:pt-0 sm:flex-row sm:items-center sm:justify-between dark:border-zinc-700"
                            >
                                <div class="flex items-start gap-3">
                                    <div class="rounded-lg bg-zinc-100 p-3 dark:bg-zinc-800 shrink-0">
                                        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'finger-print', 'class' => 'size-5']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'finger-print','class' => 'size-5']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'finger-print', 'class' => 'size-5'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                    </div>

                                    <div class="space-y-1">
                                        <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>
                                            <?php echo e($passkey->name ?: 'Passkey'); ?>

                                        <?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, [], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>

                                        <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'text-xs']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                            <?php echo e(__('Registered')); ?>:
                                            <?php echo e($passkey->created_at?->format('d M Y H:i') ?? '-'); ?>

                                        <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'text-xs'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($passkey->last_used_at): ?>
                                            <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'text-xs']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                                <?php echo e(__('Last used')); ?>:
                                                <?php echo e($passkey->last_used_at->format('d M Y H:i')); ?>

                                            <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'text-xs'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>

                                
                                <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['type' => 'button','variant' => 'danger','size' => 'sm','wire:click' => 'confirmDelete('.e($passkey->id).')','class' => 'w-full sm:w-auto shrink-0']; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?>
                                    <?php echo e(__('Delete')); ?>

                                <?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['type' => 'button', 'variant' => 'danger', 'size' => 'sm', 'wire:click' => $__data19e9f12f8a300195bcfcda1eb1bbca00['wire:click'], 'class' => 'w-full sm:w-auto shrink-0'], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <div class="rounded-lg border border-dashed border-zinc-300 p-6 text-center dark:border-zinc-700 h-full flex flex-col justify-center items-center">
                                <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['name' => 'finger-print', 'class' => 'mx-auto size-10 text-zinc-400']); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_adf4f9f4d4b9749b7256198b8759ef9f')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/icon/index.blade.php'); } ?>
<?php $__componentData = ['name' => 'finger-print','class' => 'mx-auto size-10 text-zinc-400']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _adf4f9f4d4b9749b7256198b8759ef9f($__blaze, $__componentData, ['name' => 'finger-print', 'class' => 'mx-auto size-10 text-zinc-400'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                                <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['class' => 'mt-3']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>
                                    <?php echo e(__('No passkeys registered')); ?>

                                <?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['class' => 'mt-3'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                                <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'mt-1']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                    <?php echo e(__('Daftarkan passkey pertama Anda melalui tombol di sebelah kiri.')); ?>

                                <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'mt-1'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => 'space-y-5 h-full !p-6 shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>

                </div>

            </div>

        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal951a5936e8413b65cd052beecc1fba57)): ?>
<?php $attributes = $__attributesOriginal951a5936e8413b65cd052beecc1fba57; ?>
<?php unset($__attributesOriginal951a5936e8413b65cd052beecc1fba57); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal951a5936e8413b65cd052beecc1fba57)): ?>
<?php $component = $__componentOriginal951a5936e8413b65cd052beecc1fba57; ?>
<?php unset($__componentOriginal951a5936e8413b65cd052beecc1fba57); ?>
<?php endif; ?>

    
    <?php if (!function_exists('_5747411e84d8336c182a67a41526d1fa')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/modal/index.blade.php'); } ?>
<?php if (isset($__slots5747411e84d8336c182a67a41526d1fa)) { $__slotsStack5747411e84d8336c182a67a41526d1fa[] = $__slots5747411e84d8336c182a67a41526d1fa; } ?>
<?php if (isset($__data5747411e84d8336c182a67a41526d1fa)) { $__dataStack5747411e84d8336c182a67a41526d1fa[] = $__data5747411e84d8336c182a67a41526d1fa; } ?>
<?php $__data5747411e84d8336c182a67a41526d1fa = ['wire:model' => 'showDeleteModal','class' => 'max-w-md']; ?>
<?php $__slots5747411e84d8336c182a67a41526d1fa = []; ?>
<?php $__blaze->pushData($__data5747411e84d8336c182a67a41526d1fa); ?>
<?php ob_start(); ?>
        <div class="space-y-6">
            <div>
                <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['size' => 'lg']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?>
                    <?php echo e(__('Delete Passkey')); ?>

                <?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['size' => 'lg'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>
                <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'mt-2']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                    <?php echo e(__('Apakah Anda yakin ingin menghapus passkey ini? Anda tidak akan bisa menggunakan passkey ini untuk login lagi.')); ?>

                <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'mt-2'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>
            </div>

            <div class="flex gap-2">
                <?php if (!function_exists('_2dd76ee6571eb78450122ecb1eef6b8d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/spacer.blade.php'); } ?>
<?php $__componentData = []; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _2dd76ee6571eb78450122ecb1eef6b8d($__blaze, $__componentData, [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

                <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['type' => 'button','variant' => 'ghost','wire:click' => '$set(\'showDeleteModal\', false)']; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?>
                    <?php echo e(__('Cancel')); ?>

                <?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['type' => 'button', 'variant' => 'ghost', 'wire:click' => '$set(\'showDeleteModal\', false)'], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>

                <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['type' => 'button','variant' => 'danger','wire:click' => 'deletePasskey']; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?>
                    <?php echo e(__('Delete Passkey')); ?>

                <?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['type' => 'button', 'variant' => 'danger', 'wire:click' => 'deletePasskey'], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>
            </div>
        </div>
    <?php $__slots5747411e84d8336c182a67a41526d1fa['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5747411e84d8336c182a67a41526d1fa); ?>
<?php _5747411e84d8336c182a67a41526d1fa($__blaze, $__data5747411e84d8336c182a67a41526d1fa, ['wire:model' => 'showDeleteModal', 'class' => 'max-w-md'], $__slots5747411e84d8336c182a67a41526d1fa, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5747411e84d8336c182a67a41526d1fa)) { $__slots5747411e84d8336c182a67a41526d1fa = array_pop($__slotsStack5747411e84d8336c182a67a41526d1fa); } ?>
<?php if (! empty($__dataStack5747411e84d8336c182a67a41526d1fa)) { $__data5747411e84d8336c182a67a41526d1fa = array_pop($__dataStack5747411e84d8336c182a67a41526d1fa); } ?>
<?php $__blaze->popData(); ?>
</section><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/livewire/settings/passkeys.blade.php ENDPATH**/ ?>