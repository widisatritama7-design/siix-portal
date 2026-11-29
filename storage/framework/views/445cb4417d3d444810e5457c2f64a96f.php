<?php # [BlazeVersion]:{v3} ?>
<section class="w-full">
    <?php echo $__env->make('partials.settings-heading', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if (!function_exists('_ccac1c6bb456d42cf3cfd643629ecb4e')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/heading.blade.php'); } ?>
<?php if (isset($__slotsccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__slotsccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php if (isset($__dataccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataStackccac1c6bb456d42cf3cfd643629ecb4e[] = $__dataccac1c6bb456d42cf3cfd643629ecb4e; } ?>
<?php $__dataccac1c6bb456d42cf3cfd643629ecb4e = ['class' => 'sr-only']; ?>
<?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e = []; ?>
<?php $__blaze->pushData($__dataccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php ob_start(); ?><?php echo e(__('Profile settings')); ?><?php $__slotsccac1c6bb456d42cf3cfd643629ecb4e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsccac1c6bb456d42cf3cfd643629ecb4e); ?>
<?php _ccac1c6bb456d42cf3cfd643629ecb4e($__blaze, $__dataccac1c6bb456d42cf3cfd643629ecb4e, ['class' => 'sr-only'], $__slotsccac1c6bb456d42cf3cfd643629ecb4e, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__slotsccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__slotsStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php if (! empty($__dataStackccac1c6bb456d42cf3cfd643629ecb4e)) { $__dataccac1c6bb456d42cf3cfd643629ecb4e = array_pop($__dataStackccac1c6bb456d42cf3cfd643629ecb4e); } ?>
<?php $__blaze->popData(); ?>

    <?php if (isset($component)) { $__componentOriginal951a5936e8413b65cd052beecc1fba57 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal951a5936e8413b65cd052beecc1fba57 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.settings.layout','data' => ['heading' => __('Profile'),'subheading' => __('Update your name and email address')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('settings.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Profile')),'subheading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('Update your name and email address'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <?php if (!function_exists('_4ec491aec76c21b898330fbddc0fb8e4')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/card/index.blade.php'); } ?>
<?php if (isset($__slots4ec491aec76c21b898330fbddc0fb8e4)) { $__slotsStack4ec491aec76c21b898330fbddc0fb8e4[] = $__slots4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php if (isset($__data4ec491aec76c21b898330fbddc0fb8e4)) { $__dataStack4ec491aec76c21b898330fbddc0fb8e4[] = $__data4ec491aec76c21b898330fbddc0fb8e4; } ?>
<?php $__data4ec491aec76c21b898330fbddc0fb8e4 = ['class' => '!p-0 space-y-0 overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300']; ?>
<?php $__slots4ec491aec76c21b898330fbddc0fb8e4 = []; ?>
<?php $__blaze->pushData($__data4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php ob_start(); ?>
            <!-- Profile Form -->
            <form wire:submit="updateProfileInformation" class="p-6 space-y-6">
                <?php if (!function_exists('_097d090efcd4e6e44e8bb88ba22bb3be')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php'); } ?>
<?php $__componentData = ['wire:model' => 'name','label' => __('Name'),'type' => 'text','required' => true,'autofocus' => true,'autocomplete' => 'name']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _097d090efcd4e6e44e8bb88ba22bb3be($__blaze, $__componentData, ['wire:model' => 'name', 'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['label']), 'type' => 'text', 'required' => true, 'autofocus' => true, 'autocomplete' => 'name'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

                <div>
                    <?php if (!function_exists('_097d090efcd4e6e44e8bb88ba22bb3be')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/input/index.blade.php'); } ?>
<?php $__componentData = ['wire:model' => 'email','label' => __('Email'),'type' => 'email','required' => true,'autocomplete' => 'email']; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _097d090efcd4e6e44e8bb88ba22bb3be($__blaze, $__componentData, ['wire:model' => 'email', 'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__componentData['label']), 'type' => 'email', 'required' => true, 'autocomplete' => 'email'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->hasUnverifiedEmail): ?>
                        <div>
                            <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'mt-4']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                <?php echo e(__('Your email address is unverified.')); ?>


                                <?php if (!function_exists('_732a59569537d7366e229f6e31c3aa29')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/link.blade.php'); } ?>
<?php if (isset($__slots732a59569537d7366e229f6e31c3aa29)) { $__slotsStack732a59569537d7366e229f6e31c3aa29[] = $__slots732a59569537d7366e229f6e31c3aa29; } ?>
<?php if (isset($__data732a59569537d7366e229f6e31c3aa29)) { $__dataStack732a59569537d7366e229f6e31c3aa29[] = $__data732a59569537d7366e229f6e31c3aa29; } ?>
<?php $__data732a59569537d7366e229f6e31c3aa29 = ['class' => 'text-sm cursor-pointer','wire:click.prevent' => 'resendVerificationNotification']; ?>
<?php $__slots732a59569537d7366e229f6e31c3aa29 = []; ?>
<?php $__blaze->pushData($__data732a59569537d7366e229f6e31c3aa29); ?>
<?php ob_start(); ?>
                                    <?php echo e(__('Click here to re-send the verification email.')); ?>

                                <?php $__slots732a59569537d7366e229f6e31c3aa29['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots732a59569537d7366e229f6e31c3aa29); ?>
<?php _732a59569537d7366e229f6e31c3aa29($__blaze, $__data732a59569537d7366e229f6e31c3aa29, ['class' => 'text-sm cursor-pointer', 'wire:click.prevent' => 'resendVerificationNotification'], $__slots732a59569537d7366e229f6e31c3aa29, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack732a59569537d7366e229f6e31c3aa29)) { $__slots732a59569537d7366e229f6e31c3aa29 = array_pop($__slotsStack732a59569537d7366e229f6e31c3aa29); } ?>
<?php if (! empty($__dataStack732a59569537d7366e229f6e31c3aa29)) { $__data732a59569537d7366e229f6e31c3aa29 = array_pop($__dataStack732a59569537d7366e229f6e31c3aa29); } ?>
<?php $__blaze->popData(); ?>
                            <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'mt-4'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status') === 'verification-link-sent'): ?>
                                <?php if (!function_exists('_23a4411332042c0019af58600ca0267d')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/text.blade.php'); } ?>
<?php if (isset($__slots23a4411332042c0019af58600ca0267d)) { $__slotsStack23a4411332042c0019af58600ca0267d[] = $__slots23a4411332042c0019af58600ca0267d; } ?>
<?php if (isset($__data23a4411332042c0019af58600ca0267d)) { $__dataStack23a4411332042c0019af58600ca0267d[] = $__data23a4411332042c0019af58600ca0267d; } ?>
<?php $__data23a4411332042c0019af58600ca0267d = ['class' => 'mt-2 font-medium !dark:text-green-400 !text-green-600']; ?>
<?php $__slots23a4411332042c0019af58600ca0267d = []; ?>
<?php $__blaze->pushData($__data23a4411332042c0019af58600ca0267d); ?>
<?php ob_start(); ?>
                                    <?php echo e(__('A new verification link has been sent to your email address.')); ?>

                                <?php $__slots23a4411332042c0019af58600ca0267d['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots23a4411332042c0019af58600ca0267d); ?>
<?php _23a4411332042c0019af58600ca0267d($__blaze, $__data23a4411332042c0019af58600ca0267d, ['class' => 'mt-2 font-medium !dark:text-green-400 !text-green-600'], $__slots23a4411332042c0019af58600ca0267d, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack23a4411332042c0019af58600ca0267d)) { $__slots23a4411332042c0019af58600ca0267d = array_pop($__slotsStack23a4411332042c0019af58600ca0267d); } ?>
<?php if (! empty($__dataStack23a4411332042c0019af58600ca0267d)) { $__data23a4411332042c0019af58600ca0267d = array_pop($__dataStack23a4411332042c0019af58600ca0267d); } ?>
<?php $__blaze->popData(); ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center justify-end">
                        <?php if (!function_exists('_19e9f12f8a300195bcfcda1eb1bbca00')) { require $__blaze->compile('/www/wwwroot/test.siix-ems.co.id/siix-portal/vendor/livewire/flux/src/../stubs/resources/views/flux/button/index.blade.php'); } ?>
<?php if (isset($__slots19e9f12f8a300195bcfcda1eb1bbca00)) { $__slotsStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__slots19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php if (isset($__data19e9f12f8a300195bcfcda1eb1bbca00)) { $__dataStack19e9f12f8a300195bcfcda1eb1bbca00[] = $__data19e9f12f8a300195bcfcda1eb1bbca00; } ?>
<?php $__data19e9f12f8a300195bcfcda1eb1bbca00 = ['variant' => 'primary','type' => 'submit','class' => 'w-full']; ?>
<?php $__slots19e9f12f8a300195bcfcda1eb1bbca00 = []; ?>
<?php $__blaze->pushData($__data19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php ob_start(); ?><?php echo e(__('Save')); ?><?php $__slots19e9f12f8a300195bcfcda1eb1bbca00['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots19e9f12f8a300195bcfcda1eb1bbca00); ?>
<?php _19e9f12f8a300195bcfcda1eb1bbca00($__blaze, $__data19e9f12f8a300195bcfcda1eb1bbca00, ['variant' => 'primary', 'type' => 'submit', 'class' => 'w-full'], $__slots19e9f12f8a300195bcfcda1eb1bbca00, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__slots19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__slotsStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php if (! empty($__dataStack19e9f12f8a300195bcfcda1eb1bbca00)) { $__data19e9f12f8a300195bcfcda1eb1bbca00 = array_pop($__dataStack19e9f12f8a300195bcfcda1eb1bbca00); } ?>
<?php $__blaze->popData(); ?>
                    </div>

                    <?php if (isset($component)) { $__componentOriginala665a74688c74e9ee80d4fedd2b98434 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala665a74688c74e9ee80d4fedd2b98434 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action-message','data' => ['class' => 'me-3','on' => 'profile-updated']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-message'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'me-3','on' => 'profile-updated']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                        <?php echo e(__('Saved.')); ?>

                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala665a74688c74e9ee80d4fedd2b98434)): ?>
<?php $attributes = $__attributesOriginala665a74688c74e9ee80d4fedd2b98434; ?>
<?php unset($__attributesOriginala665a74688c74e9ee80d4fedd2b98434); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala665a74688c74e9ee80d4fedd2b98434)): ?>
<?php $component = $__componentOriginala665a74688c74e9ee80d4fedd2b98434; ?>
<?php unset($__componentOriginala665a74688c74e9ee80d4fedd2b98434); ?>
<?php endif; ?>
                </div>
            </form>
        <?php $__slots4ec491aec76c21b898330fbddc0fb8e4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4ec491aec76c21b898330fbddc0fb8e4); ?>
<?php _4ec491aec76c21b898330fbddc0fb8e4($__blaze, $__data4ec491aec76c21b898330fbddc0fb8e4, ['class' => '!p-0 space-y-0 overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300'], $__slots4ec491aec76c21b898330fbddc0fb8e4, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4ec491aec76c21b898330fbddc0fb8e4)) { $__slots4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__slotsStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php if (! empty($__dataStack4ec491aec76c21b898330fbddc0fb8e4)) { $__data4ec491aec76c21b898330fbddc0fb8e4 = array_pop($__dataStack4ec491aec76c21b898330fbddc0fb8e4); } ?>
<?php $__blaze->popData(); ?>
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
</section><?php /**PATH /www/wwwroot/test.siix-ems.co.id/siix-portal/resources/views/livewire/settings/profile.blade.php ENDPATH**/ ?>