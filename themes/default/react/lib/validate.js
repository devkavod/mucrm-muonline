export function rejectInvalid(form, schema) {
    const parsed = schema.safeParse(form.data)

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
