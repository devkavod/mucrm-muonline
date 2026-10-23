import { useMemo, useState } from 'react'
import { Link, useForm, usePage } from '@inertiajs/react'
import { route } from '@mucrm/route'
import { Section } from '@theme/components/Section'
import { itemImage, money } from '@theme/lib/list'

export default function Show({ category, subCategory, item, coin, itemOptions }) {
    const { app } = usePage().props
    const options = itemOptions || {}
    const excellent = options.excellent && typeof options.excellent === 'object' ? Object.entries(options.excellent) : []
    const maxExcellent = Number(subCategory?.excellent_count || 0)
    const taxes = {
        excellent: Number(subCategory?.tax_excellent || 0),
        luck: Number(subCategory?.tax_luck || 0),
        skill: Number(subCategory?.tax_skill || 0),
        level: Number(subCategory?.tax_level || 0),
    }
    const form = useForm({
        level: '0',
        luck: false,
        skill: false,
        ancient: '',
        item_380: false,
        harmony: '0',
        sockets: Array.from({ length: Number(options.max_sockets || 0) }, () => '255'),
        excellents: {},
    })
    const [notice, setNotice] = useState('')
    const selectedCount = Object.values(form.data.excellents).filter(Boolean).length
    const total = useMemo(() => {
        let price = Number(item?.price || 0)
        price += Number(form.data.level || 0) * taxes.level
        price += selectedCount * taxes.excellent
        if (form.data.luck) price += taxes.luck
        if (form.data.skill) price += taxes.skill
        return price
    }, [form.data.level, form.data.luck, form.data.skill, item?.price, selectedCount, taxes.excellent, taxes.level, taxes.luck, taxes.skill])

    function toggleExcellent(key) {
        if (!form.data.excellents[key] && selectedCount >= maxExcellent) {
            return
        }
        form.setData('excellents', { ...form.data.excellents, [key]: !form.data.excellents[key] })
    }

    function setSocket(index, value) {
        const next = [...form.data.sockets]
        const number = Number(value)
        if (!category?.repeat_socket && number < 250 && next.some((current, currentIndex) => Number(current) === number && currentIndex !== index)) {
            setNotice('Este atributo já foi selecionado em outro slot!')
            next[index] = '254'
        } else {
            setNotice('')
            next[index] = value
        }
        form.setData('sockets', next)
    }

    function submit(event) {
        event.preventDefault()
        const payload = { level: form.data.level, harmony: form.data.harmony, sockets: form.data.sockets }
        if (form.data.luck) payload.luck = '1'
        if (form.data.skill) payload.skill = '1'
        if (form.data.item_380) payload.item_380 = '1'
        if (form.data.ancient === 'ancient_1' || form.data.ancient === 'both') payload.ancient_1 = '1'
        if (form.data.ancient === 'ancient_2') payload.ancient_2 = '1'
        Object.entries(form.data.excellents).forEach(([key, on]) => {
            if (on) payload[key] = '1'
        })
        form.transform(() => payload)
        form.post(route('buy.item', { category: category.slug, subcategory: subCategory.slug, item: item.id }))
    }

    const seeds = options.socket_seeds && typeof options.socket_seeds === 'object' ? Object.entries(options.socket_seeds) : []

    return (
        <Section title={`Shopping / ${subCategory?.name || ''} / ${item?.proto?.name || ''}`}>
            <div className="p-4">
                <Link href={route('shoppings.category.subcategory', { category: category.slug, subcategory: subCategory.slug })} className="inline-flex rounded border border-zinc-800 px-4 py-2 text-xs font-bold uppercase tracking-widest text-zinc-500">Voltar</Link>
                {notice ? <p className="mt-3 rounded border border-amber-800 bg-amber-500/10 p-2 text-xs text-amber-200">{notice}</p> : null}
                <form onSubmit={submit} className="mt-4 grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                    <div className="space-y-4 lg:col-span-4">
                        <div className="flex justify-center rounded border border-zinc-800 bg-zinc-900/20 p-12">
                            <img src={itemImage(app.url, item?.proto?.image)} alt={item?.proto?.name || ''} className="h-24 w-24 object-contain" />
                        </div>
                        <div className="rounded border border-zinc-800 bg-zinc-900 p-3 text-center">
                            <p className="text-3xl font-medium text-white">{money(total)}</p>
                            <p className="text-sm font-bold uppercase tracking-widest text-zinc-500">{coin?.name}</p>
                            <button type="submit" disabled={form.processing} className="mt-4">{form.processing ? 'Aguarde...' : 'Comprar'}</button>
                        </div>
                    </div>
                    <div className="space-y-4 lg:col-span-8">
                        <div className="flex items-center justify-between rounded border border-zinc-800 bg-zinc-900/40 px-4 py-2 text-xs">
                            <span>Configuração de Excelentes</span>
                            <span className="font-bold text-zinc-400">{selectedCount} / {maxExcellent}</span>
                        </div>
                        {Number(subCategory?.level) > 0 ? (
                            <label className="block space-y-2 text-xs font-bold uppercase tracking-widest text-zinc-500">
                                Level do Item
                                <select value={form.data.level} onChange={(event) => form.setData('level', event.target.value)} className="w-full rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs normal-case text-zinc-200">
                                    {Array.from({ length: Number(subCategory.level) + 1 }, (_, level) => <option key={level} value={level}>+ {level}</option>)}
                                </select>
                            </label>
                        ) : null}
                        {subCategory?.luck ? <Check label="Luck (Jewel of Soul +25% / Critical +5%)" checked={form.data.luck} onChange={(checked) => form.setData('luck', checked)} /> : null}
                        {subCategory?.skill ? <Check label="Weapon skill" checked={form.data.skill} onChange={(checked) => form.setData('skill', checked)} /> : null}
                        {excellent.map(([key, label]) => {
                            const number = String(key).replace('option_', '')
                            const name = `excellent_${number}`
                            return <Check key={name} label={label} checked={Boolean(form.data.excellents[name])} onChange={() => toggleExcellent(name)} />
                        })}
                        {category?.ancient_active && options.can_ancient ? (
                            <div className="space-y-2">
                                <p className="text-[10px] font-bold uppercase tracking-widest text-zinc-500">Ancient</p>
                                {Number(category.ancient_mode) === 1 ? (
                                    <Check label="Ativar Atributos Ancestrais" checked={form.data.ancient === 'ancient_1'} onChange={(checked) => form.setData('ancient', checked ? 'ancient_1' : '')} />
                                ) : (
                                    <>
                                        <Check label="Ancient Tier 1 (Pequeno)" checked={form.data.ancient === 'ancient_1'} onChange={(checked) => form.setData('ancient', checked ? 'ancient_1' : '')} />
                                        <Check label="Ancient Tier 2 (Grande)" checked={form.data.ancient === 'ancient_2'} onChange={(checked) => form.setData('ancient', checked ? 'ancient_2' : '')} />
                                    </>
                                )}
                            </div>
                        ) : null}
                        {category?.use_380_active && options.can_380 ? <Check label="Ativar Item 380" checked={form.data.item_380} onChange={(checked) => form.setData('item_380', checked)} /> : null}
                        {category?.harmony_active && options.can_harmony ? (
                            <label className="block space-y-2 text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                                Adicional de Harmony
                                <select value={form.data.harmony} onChange={(event) => form.setData('harmony', event.target.value)} className="w-full rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs normal-case text-zinc-200">
                                    <option value="0">Nenhum (Item Limpo)</option>
                                    {rowsOf(options.harmony_options).map((option) => <option key={option.value} value={option.value}>{option.label}</option>)}
                                </select>
                            </label>
                        ) : null}
                        {category?.socket_active && options.can_socket ? (
                            <div className="space-y-2 rounded border border-zinc-800 bg-zinc-900/20 p-4">
                                <p className="text-[10px] font-semibold uppercase tracking-widest text-zinc-500">Socket System (máx. {options.max_sockets})</p>
                                {form.data.sockets.map((value, index) => (
                                    <select key={index} value={value} onChange={(event) => setSocket(index, event.target.value)} className="w-full rounded border border-zinc-800 bg-zinc-950 px-3 py-2 text-[11px] text-zinc-300">
                                        <option value="255">Slot Vazio</option>
                                        {seeds.map(([element, group]) => (
                                            <optgroup key={element} label={element}>
                                                {Object.entries(group || {}).map(([id, description]) => <option key={id} value={id}>{description}</option>)}
                                            </optgroup>
                                        ))}
                                    </select>
                                ))}
                            </div>
                        ) : null}
                    </div>
                </form>
            </div>
        </Section>
    )
}

function Check({ label, checked, onChange }) {
    return (
        <label className="flex items-center gap-3 rounded border border-zinc-800 bg-zinc-900/40 px-2 py-2 text-xs font-semibold text-zinc-300">
            <input type="checkbox" checked={checked} onChange={(event) => onChange(event.target.checked)} />
            {label}
        </label>
    )
}

function rowsOf(value) {
    return Array.isArray(value) ? value : []
}
