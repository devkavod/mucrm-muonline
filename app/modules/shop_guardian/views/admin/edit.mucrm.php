<?= view('panels.admin._components.title', ['title' => 'Editar Shopping']) ?>

<div class="p-4 mx-auto bg-[#0A0A0A] rounded-lg border border-[#222222]/80 shadow-sm mt-6">
    
    <div class="flex items-center justify-between border-b border-[#222222] pb-4 mb-6">
        <?= view('panels.admin._components.button-action', [
            'route' => 'admin.guardian.packages',
            'label' => 'Voltar',
            'icon'  => 'arrow-left',
        ]) ?>
    </div>
    
    <?= view('panels.admin._components.alert-message') ?>

    <form action="<?= e(to('admin.guardian.package.update', ['package' => $package->id])) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
        <?= csrf() ?> 
        <?= method('PUT') ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <?= view('panels.admin._components.input', [
                'type'        => 'text',
                'label'       => 'Nome do Pacote',
                'model'       => 'name',
                'value'       => $package->name,
                'placeholder' => 'Ex: Kit Iniciante Guardian',
            ]) ?>
            <div class="mb-5">
                        <label for="coin_discount" class="block text-[#FAFAFA] text-xs font-semibold mb-2">
                            Moeda de Desconto
                        </label>

                        <select name="coin_discount" id="coin_discount" autocomplete="off" 
                                class="w-full bg-[#0A0A0A] text-[#FAFAFA] border border-[#222222]  rounded py-2.5 px-4 transition-all duration-200
                            placeholder:text-[#737373] outline-none
                            focus:outline-none text-sm focus:border-[#3B82F6] focus:ring-1 focus:ring-[#3B82F6]/20">
                    <option value="" disabled selected>Selecione a moeda de desconto</option>
                    
                    <?php foreach ($coins as $key => $val): ?> 
                        <option value="<?= e($key) ?>" <?= e(old('coin_discount', $package->coin_discount) == $key ? 'selected' : '') ?>>
                            <?= e($val['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="text-xs text-red-500"><?= e(error('coin_discount')) ?></span>
            </div>
            <div>
                <?= view('panels.admin._components.input', [
                    'type'        => 'number',
                    'label'       => 'Preço (Coins)',
                    'model'       => 'price',
                    'placeholder' => '0',
                    'value'       => $package->price,
                ]) ?> 
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <?= view('panels.admin._components.input', [
                    'type'        => 'file',
                    'label'       => 'Imagem do Pacote',
                    'model'       => 'imagem',
                    'placeholder' => 'Selecione uma imagem',
                ]) ?>
            </div>

            <div>
                <?= view('panels.admin._components.select', [
                    'label'       => 'Tipo de Venda',
                    'model'       => 'limited',
                    'placeholder' => 'Selecione o tipo de venda',
                    'options'     => ['0' => 'Ilimitado', '1' => 'Limitado'],
                ]) ?>
            </div>

            <div>
                <?= view('panels.admin._components.input', [
                    'type'        => 'number',
                    'label'       => 'Quantidade em Estoque',
                    'model'       => 'quantity',
                    'placeholder' => '0',
                    'value'       => $package->quantity,
                ]) ?>
            </div>
        </div>

        <div class="gap-5 border-t border-[#222222] pt-5">
            <div class="flex flex-col space-y-1.5">
                <label class="text-[#A1A1A1] font-semibold text-xs tracking-wide">Descrição do Pacote <sup>Separe por vírgula</sup></label>
                <textarea 
                    class="w-full min-h-[115px] max-h-[115px] p-3 text-sm  rounded border border-[#222222] bg-[#111111]/50 text-[#FAFAFA] placeholder-zinc-400 focus:border-[#3B82F6] focus:bg-[#0A0A0A] focus:ring-4 focus:ring-zinc-100 focus:outline-none transition-all resize-none" 
                    name="description" 
                    placeholder="Descreva lo que inclui este pacote..."><?= e(old('description', $package->description)) ?></textarea>
            </div>
        </div>

        <div class="flex items-center justify-end border-t border-[#222222] pt-5 mt-4">
            <?= view('panels.admin._components.button-submit', ['title' => 'Atualizar Paquete']) ?>
        </div>
    </form>
</div>