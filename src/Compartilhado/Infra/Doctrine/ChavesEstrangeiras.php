<?php

declare(strict_types=1);

namespace Locadora\Compartilhado\Infra\Doctrine;

use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use Doctrine\ORM\Tools\ToolEvents;

/**
 * No código, um agregado referencia outro só pelo id. No banco, a integridade referencial
 * continua valendo: estas chaves entram no schema sem criar associações entre os contextos.
 */
final class ChavesEstrangeiras implements EventSubscriber
{
    private const CHAVES = [
        ['veiculo', 'categoria_id', 'categoria'],
        ['locacao', 'cliente_id', 'cliente'],
        ['locacao', 'categoria_id', 'categoria'],
        ['locacao', 'veiculo_id', 'veiculo'],
        ['usuario', 'cliente_id', 'cliente'],
        ['token_de_acesso', 'usuario_id', 'usuario'],
    ];

    public function getSubscribedEvents(): array
    {
        return [ToolEvents::postGenerateSchema];
    }

    public function postGenerateSchema(GenerateSchemaEventArgs $args): void
    {
        $schema = $args->getSchema();
        foreach (self::CHAVES as [$tabela, $coluna, $alvo]) {
            $schema->getTable($tabela)->addForeignKeyConstraint($alvo, [$coluna], ['id'], [], "fk_{$tabela}_{$coluna}");
        }
    }
}
