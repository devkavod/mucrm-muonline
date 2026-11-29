<script>
    (function () {
        window.marketItemTooltip = function () {
            return {
                showTooltip: false,
                posX: -9999,
                posY: -9999,
                lastEvent: null,

                updatePos(event) {
                    this.lastEvent = event;
                    if (this.showTooltip) this.calculatePos(event);
                },

                calculatePos(event) {
                    if (!event) return;

                    const margin = 12;
                    const offset = 16;
                    const viewportW = window.innerWidth;
                    const viewportH = window.innerHeight;
                    const el = this.$refs && this.$refs.tooltip;
                    const tooltipW = el && el.offsetWidth ? el.offsetWidth : 320;
                    const tooltipH = el && el.offsetHeight ? el.offsetHeight : 320;

                    let x = event.clientX + offset;
                    let y = event.clientY + offset;

                    // Sem espaço embaixo: abre para cima do cursor.
                    if (y + tooltipH + margin > viewportH) {
                        y = event.clientY - tooltipH - offset;
                    }

                    // Sem espaço à direita: abre para a esquerda do cursor.
                    if (x + tooltipW + margin > viewportW) {
                        x = event.clientX - tooltipW - offset;
                    }

                    // Nunca sai da tela: encosta no limite (fundo/topo/laterais).
                    this.posX = Math.max(margin, Math.min(x, viewportW - tooltipW - margin));
                    this.posY = Math.max(margin, Math.min(y, viewportH - tooltipH - margin));
                },

                showItemTooltip(event) {
                    if (event) this.lastEvent = event;
                    this.showTooltip = true;

                    this.$nextTick(() => {
                        if (this.lastEvent) this.calculatePos(this.lastEvent);

                        // Mede de novo após o paint, já com o tamanho real.
                        requestAnimationFrame(() => {
                            if (this.lastEvent) this.calculatePos(this.lastEvent);
                        });
                    });
                },

                hideItemTooltip() {
                    this.showTooltip = false;
                }
            };
        };
    })();
</script>
