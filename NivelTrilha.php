<?php
declare(strict_types=1);

/**
 * Níveis disponíveis para as trilhas de aprendizagem.
 */
enum NivelTrilha: string
{
    case Iniciante = 'iniciante';
    case Intermediario = 'intermediario';
    case Avancado = 'avancado';

    /**
     * Retorna o rótulo exibido na interface.
     */
    public function rotulo(): string
    {
        return match ($this) {
            self::Iniciante => 'Iniciante',
            self::Intermediario => 'Intermediário',
            self::Avancado => 'Avançado',
        };
    }

    /**
     * Retorna a classe CSS do selo de nível.
     */
    public function classe_badge(): string
    {
        return match ($this) {
            self::Iniciante => 'badge--nivel-iniciante',
            self::Intermediario => 'badge--nivel-intermediario',
            self::Avancado => 'badge--nivel-avancado',
        };
    }

    /**
     * Lista as opções para campos de seleção.
     *
     * @return array<string, string>
     */
    public static function opcoes(): array
    {
        $opcoes = [];

        foreach (self::cases() as $nivel) {
            $opcoes[$nivel->value] = $nivel->rotulo();
        }

        return $opcoes;
    }

    /**
     * Tenta converter um valor vindo do banco/formulário.
     */
    public static function de_valor(string $valor): ?self
    {
        return self::tryFrom($valor);
    }
}
