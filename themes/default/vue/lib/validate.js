export function rejectInvalid(form, schema) {
    // No Vue, useForm expõe data() como método; no React, data é o objeto.
    const values = typeof form.data === 'function' ? form.data() : form.data
    const parsed = schema.safeParse(values)

    form.clearErrors()

    if (parsed.success) {
        return false
    }

    const errors = {}

    for (const issue of parsed.error.issues) {
        const key = String(issue.path[0] ?? '')

        if (key === '' || errors[key]) {
            continue
        }

        errors[key] = issue.message
    }

    form.setError(errors)

    return true
}
