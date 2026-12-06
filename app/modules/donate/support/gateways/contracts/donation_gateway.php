<?php

namespace MUCRM\modules\donate\support\gateways\contracts;

/**
 * Contrato de gateway de doação.
 * Para adicionar Stripe (ou outro): criar a classe, registrar em donation_gateways::drivers().
 */
interface donation_gateway
{
    /** Código do gateway (ex.: mercadopago). */
    public function code(): string;

    /** Nome exibido para o jogador. */
    public function label(): string;

    /** Descrição curta para o painel admin. */
    public function description(): string;

    /** false = placeholder (ex.: Stripe antes da integração). */
    public function implemented(): bool;

    /** Se o admin ligou o gateway. */
    public function is_active(): bool;

    /** Se as credenciais estão preenchidas. */
    public function is_configured(): bool;

    /** Implementado, ligado e configurado. */
    public function is_ready(): bool;

    /**
     * Campos de credencial no admin.
     *
     * @return array<int, array{model: string, label: string, placeholder?: string, hint?: string}>
     */
    public function credential_fields(): array;

    /** Nome do campo do toggle (ex.: mercadopago_active). */
    public function active_field(): string;

    /**
     * Valida ativação a partir do POST.
     * @return string|null mensagem de erro ou null se ok
     */
    public function validate_save(array $input, bool $wantActive): ?string;

    /**
     * Payload para config_write (chaves completas user.donation.*).
     *
     * @return array<string, mixed>
     */
    public function config_payload(array $input, bool $wantActive): array;

    /**
     * Gera URL de checkout. Só chamado se is_ready().
     */
    public function create_checkout(float $amount, ?string $streamerToken = null): ?string;
}
