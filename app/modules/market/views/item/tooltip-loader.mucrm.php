<script>
    window.marketItemTooltip = window.marketItemTooltip || function (url) {
        return {
            showTooltip: false,
            tooltipLoading: false,
            tooltipLoaded: false,
            tooltipHtml: '',
            posX: 0,
            posY: 0,

            updatePos(event) {
                this.posX = event.clientX + 15;
                this.posY = event.clientY + 15;
            },

            showItemTooltip() {
                this.showTooltip = true;
                this.loadItemTooltip();
            },

            async loadItemTooltip() {
                if (this.tooltipLoaded || this.tooltipLoading || !url) {
                    return;
                }

                this.tooltipLoading = true;

                try {
                    const response = await fetch(url, {
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (response.ok) {
                        const payload = await response.json();
                        this.tooltipHtml = typeof payload.html === 'string' ? payload.html : '';
                    }
                } catch (_) {
                    // Arquivo ausente ou resposta inválida: o tooltip fica vazio.
                } finally {
                    this.tooltipLoaded = true;
                    this.tooltipLoading = false;
                }
            }
        };
    };
</script>
