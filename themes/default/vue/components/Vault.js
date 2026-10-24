export function vaultCells(items, lines, { empties = true } = {}) {
    const placed = {}
    const covered = {}
    const rows = items && typeof items === 'object' ? items : {}

    Object.entries(rows).forEach(([lineKey, columns]) => {
        if (!columns || typeof columns !== 'object') {
            return
        }

        Object.entries(columns).forEach(([columnKey, item]) => {
            if (!item || typeof item !== 'object' || Array.isArray(item)) {
                return
            }

            const line = Number(lineKey)
            const column = Number(columnKey)
            const width = Math.max(1, Number(item.x || 1))
            const height = Math.max(1, Number(item.y || 1))

            placed[`${line}-${column}`] = item

            for (let row = line; row < line + height; row += 1) {
                for (let col = column; col < column + width; col += 1) {
                    if (row !== line || col !== column) {
                        covered[`${row}-${col}`] = true
                    }
                }
            }
        })
    })

    const cells = []

    for (let line = 0; line < lines; line += 1) {
        for (let column = 0; column < 8; column += 1) {
            const key = `${line}-${column}`

            if (covered[key]) {
                continue
            }

            const item = placed[key] || null

            if (!item && !empties) {
                continue
            }

            cells.push({ key, item })
        }
    }

    return cells
}

export function slotStyle(item) {
    return {
        gridColumn: `span ${Math.max(1, Number(item?.x || 1))}`,
        gridRow: `span ${Math.max(1, Number(item?.y || 1))}`,
    }
}

export function slotFrame(item) {
    if (item?.is_ancient) {
        return 'border-yellow-900/50 bg-yellow-950/10'
    }

    if (item?.is_excellent) {
        return 'border-blue-900/50 bg-blue-950/20'
    }

    return 'border-zinc-700/80 bg-zinc-950/80'
}
