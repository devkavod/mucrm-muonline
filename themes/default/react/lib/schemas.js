import { z } from 'zod'

const text = (max, min = 1) => z.string().trim()
    .min(min, min === 1 ? 'Este campo é obrigatório.' : `Informe pelo menos ${min} caracteres.`)
    .max(max, `Use no máximo ${max} caracteres.`)

const letters = z.string().trim().min(2, 'O nome deve ter pelo menos 2 caracteres.').max(10, 'O nome deve ter no máximo 10 caracteres.').regex(/^[A-Za-z]+$/, 'O nome deve conter apenas letras.')

const account = z.string().trim().min(4, 'A conta deve ter pelo menos 4 caracteres.').max(10, 'A conta deve ter no máximo 10 caracteres.').regex(/^[A-Za-z0-9]+$/, 'A conta deve conter apenas letras e números.')

const email = z.string().trim().min(4, 'O email deve ter pelo menos 4 caracteres.').max(200, 'O email deve ter no máximo 200 caracteres.').email('Informe um email válido.')

const digits = (size, label) => z.string().trim().regex(new RegExp(`^\\d{${size}}$`), `${label} deve ter exatamente ${size} números.`)

const imageTypes = ['image/gif', 'image/jpeg', 'image/png', 'image/webp']

function imageFile(maxMb, required) {
    return z.any().superRefine((value, ctx) => {
        if (value == null || value === '') {
            if (required) {
                ctx.addIssue({ code: 'custom', message: 'Selecione uma imagem.' })
            }

            return
        }

        if (!(value instanceof File) || !imageTypes.includes(value.type)) {
            ctx.addIssue({ code: 'custom', message: 'Tipo de arquivo inválido.' })
            return
        }

        if (value.size > maxMb * 1024 * 1024) {
            ctx.addIssue({ code: 'custom', message: `Tamanho do arquivo inválido, máximo de ${maxMb}MB.` })
        }
    })
}

export const loginSchema = z.object({
    username: z.string().trim().min(4, 'Informe seu login para acessar.').max(10, 'O login deve ter no máximo 10 caracteres.'),
    upassword: z.string().min(1, 'A senha é obrigatória.').max(10, 'A senha deve ter no máximo 10 caracteres.'),
})

export const registerSchema = z.object({
    name: letters,
    account,
    email: z.string().trim().email('Informe um email válido.'),
    password: z.string().min(6, 'A senha deve ter pelo menos 6 caracteres.').max(10, 'A senha deve ter no máximo 10 caracteres.'),
    password_confirmation: z.string().min(6, 'A confirmação deve ter pelo menos 6 caracteres.').max(10, 'A confirmação deve ter no máximo 10 caracteres.'),
    personal_id: digits(7, 'O Personal ID'),
}).refine((data) => data.password === data.password_confirmation, {
    message: 'A confirmação não confere.',
    path: ['password_confirmation'],
})

export const recoverySchema = z.object({
    email: z.string().trim().min(1, 'O email é obrigatório.').email('Informe um email válido.'),
})

export const emailSchema = z.object({
    old_email: email,
    email,
})

const password = z.string().min(1, 'A senha é obrigatória.').max(10, 'A senha deve ter no máximo 10 caracteres.').regex(/^[A-Za-z0-9]+$/, 'A senha deve ser alfanumérica.')

export const passwordSchema = z.object({
    old_password: password,
    password,
})

export const pidSchema = z.object({
    pid: digits(7, 'O personal id'),
})

export const nicknameSchema = z.object({
    nickname: z.string().trim().min(4, 'O nickname deve ter no mínimo 4 caracteres.').max(10, 'O nickname deve ter no máximo 10 caracteres.').regex(/^[A-Za-z0-9]+$/, 'O nickname só aceita letras e números.'),
})

export const moveSchema = z.object({
    move: z.string().regex(/^\d+$/, 'Selecione um mapa válido.'),
})

export const classeSchema = z.object({
    classe: z.string().regex(/^\d+$/, 'Selecione uma classe válida.'),
})

export const ticketSchema = z.object({
    department: z.enum(['financial', 'technical', 'bugs', 'complaints'], 'Selecione um departamento.'),
    subject: text(150),
    message: text(5000),
    file: imageFile(2, false),
})

export const replySchema = z.object({
    message: z.string().trim().min(1, 'Mensagem é obrigatória.').max(5000, 'Mensagem deve ter no máximo 5000 caracteres.'),
})

export const avatarSchema = z.object({
    avatar_image: imageFile(1, true),
})

export const pingSchema = z.object({
    name: z.string().trim().min(1, 'O nome é obrigatório.'),
})

export const donateSchema = z.object({
    amount: z.coerce.number({ error: 'O campo valor deve ser um número.' }).min(5, 'O valor da doação deve ser maior que R$ 5,00.').max(10000, 'O valor máximo de doação é R$ 10.000,00.'),
})

export const commentSchema = z.object({
    comment: z.string().trim().min(4, 'O comentário deve ter pelo menos 4 caracteres.').max(1000, 'O comentário deve ter no máximo 1000 caracteres.'),
})

export const exchangeSchema = z.object({
    quantity: z.coerce.number({ error: 'A quantidade precisa ser um número inteiro.' }).int('A quantidade precisa ser um número inteiro.').min(1, 'A quantidade mínima para troca é 1.'),
})

export const priceSchema = z.object({
    price: z.coerce.number({ error: 'Informe um preço numérico.' }).min(1, 'O preço mínimo é 1.'),
})

export const guardianSchema = z.object({
    qty: z.coerce.number({ error: 'Informe uma quantidade.' }).int().min(1, 'A quantidade mínima é 1.'),
})

export const characterSellSchema = z.object({
    character: z.string().min(1, 'Selecione um personagem.'),
    price: z.coerce.number({ error: 'Informe um preço numérico.' }).min(1, 'O preço mínimo é 1.'),
})
