<?php

declare(strict_types=1);

use Locadora\Acesso\Dominio\Perfil;
use Locadora\Api\Handler\Admin;
use Locadora\Api\Handler\Autenticacao;
use Locadora\Api\Handler\Catalogo;
use Locadora\Api\Handler\Conta;
use Locadora\Api\Handler\Locacoes;
use Mezzio\Application;

return static function (Application $app): void {
    $id = '{id:[0-9a-fA-F]{8}(?:-[0-9a-fA-F]{4}){3}-[0-9a-fA-F]{12}}';

    $publica = ['publica' => true];
    $todos = ['perfis' => Perfil::cases()];
    $cliente = ['perfis' => [Perfil::Cliente]];
    $equipe = ['perfis' => [Perfil::Operador, Perfil::Admin]];
    $admin = ['perfis' => [Perfil::Admin]];

    $rota = static function (string $metodo, string $caminho, string $handler, array $opcoes) use ($app): void {
        $app->route($caminho, $handler, [$metodo], "$metodo $caminho")->setOptions($opcoes);
    };

    // Público
    $rota('POST', '/v1/tokens', Autenticacao\EmitirTokenHandler::class, $publica);
    $rota('POST', '/v1/conta', Conta\CriarContaHandler::class, $publica);
    $rota('GET', '/v1/categorias', Catalogo\ListarCategoriasHandler::class, $publica);
    $rota('GET', '/v1/adicionais', Catalogo\ListarAdicionaisHandler::class, $publica);
    $rota('GET', '/v1/disponibilidade', Catalogo\ConsultarDisponibilidadeHandler::class, $publica);

    // Qualquer usuário autenticado
    $rota('DELETE', '/v1/tokens/atual', Autenticacao\RevogarTokenHandler::class, $todos);
    $rota('PUT', '/v1/conta/senha', Conta\AlterarSenhaHandler::class, $todos);

    // Cliente: só enxerga o que é dele
    $rota('GET', '/v1/conta', Conta\DetalharContaHandler::class, $cliente);
    $rota('PUT', '/v1/conta', Conta\AtualizarContaHandler::class, $cliente);
    $rota('GET', '/v1/locacoes', Locacoes\ListarLocacoesHandler::class, $cliente);
    $rota('POST', '/v1/locacoes', Locacoes\ReservarLocacaoHandler::class, $cliente);
    $rota('GET', "/v1/locacoes/$id", Locacoes\DetalharLocacaoHandler::class, $cliente);
    $rota('POST', "/v1/locacoes/$id/cancelamento", Locacoes\CancelarLocacaoHandler::class, $cliente);

    // Administração: operação da loja
    $rota('GET', '/v1/admin/painel', Admin\Painel\ResumoHandler::class, $equipe);

    $rota('GET', '/v1/admin/locacoes', Admin\Locacoes\ListarLocacoesHandler::class, $equipe);
    $rota('POST', '/v1/admin/locacoes', Admin\Locacoes\ReservarLocacaoHandler::class, $equipe);
    $rota('GET', "/v1/admin/locacoes/$id", Admin\Locacoes\DetalharLocacaoHandler::class, $equipe);
    $rota('POST', "/v1/admin/locacoes/$id/retirada", Admin\Locacoes\RetirarVeiculoHandler::class, $equipe);
    $rota('POST', "/v1/admin/locacoes/$id/devolucao", Admin\Locacoes\DevolverVeiculoHandler::class, $equipe);
    $rota('POST', "/v1/admin/locacoes/$id/cancelamento", Admin\Locacoes\CancelarLocacaoHandler::class, $equipe);
    $rota('POST', "/v1/admin/locacoes/$id/nao-comparecimento", Admin\Locacoes\RegistrarNaoComparecimentoHandler::class, $equipe);
    $rota('POST', "/v1/admin/locacoes/$id/pagamentos", Admin\Locacoes\RegistrarPagamentoHandler::class, $equipe);
    $rota('POST', "/v1/admin/locacoes/$id/reembolsos", Admin\Locacoes\RegistrarReembolsoHandler::class, $equipe);

    $rota('GET', '/v1/admin/clientes', Admin\Clientes\ListarClientesHandler::class, $equipe);
    $rota('POST', '/v1/admin/clientes', Admin\Clientes\CadastrarClienteHandler::class, $equipe);
    $rota('GET', "/v1/admin/clientes/$id", Admin\Clientes\DetalharClienteHandler::class, $equipe);
    $rota('PUT', "/v1/admin/clientes/$id", Admin\Clientes\AtualizarClienteHandler::class, $equipe);
    $rota('PUT', "/v1/admin/clientes/$id/bloqueio", Admin\Clientes\BloquearClienteHandler::class, $equipe);
    $rota('DELETE', "/v1/admin/clientes/$id/bloqueio", Admin\Clientes\DesbloquearClienteHandler::class, $equipe);

    $rota('GET', '/v1/admin/veiculos', Admin\Veiculos\ListarVeiculosHandler::class, $equipe);
    $rota('POST', '/v1/admin/veiculos', Admin\Veiculos\CadastrarVeiculoHandler::class, $admin);
    $rota('GET', "/v1/admin/veiculos/$id", Admin\Veiculos\DetalharVeiculoHandler::class, $equipe);
    $rota('PUT', "/v1/admin/veiculos/$id", Admin\Veiculos\AtualizarVeiculoHandler::class, $admin);
    $rota('PUT', "/v1/admin/veiculos/$id/manutencao", Admin\Veiculos\EnviarVeiculoParaManutencaoHandler::class, $equipe);
    $rota('DELETE', "/v1/admin/veiculos/$id/manutencao", Admin\Veiculos\LiberarVeiculoDaManutencaoHandler::class, $equipe);
    $rota('POST', "/v1/admin/veiculos/$id/baixa", Admin\Veiculos\BaixarVeiculoHandler::class, $admin);

    // Administração: preços e acessos, só para admin
    $rota('GET', '/v1/admin/categorias', Admin\Categorias\ListarCategoriasHandler::class, $equipe);
    $rota('POST', '/v1/admin/categorias', Admin\Categorias\CadastrarCategoriaHandler::class, $admin);
    $rota('PUT', "/v1/admin/categorias/$id", Admin\Categorias\AtualizarCategoriaHandler::class, $admin);
    $rota('GET', '/v1/admin/adicionais', Admin\Adicionais\ListarAdicionaisHandler::class, $equipe);
    $rota('POST', '/v1/admin/adicionais', Admin\Adicionais\CadastrarAdicionalHandler::class, $admin);
    $rota('PUT', "/v1/admin/adicionais/$id", Admin\Adicionais\AtualizarAdicionalHandler::class, $admin);
    $rota('GET', '/v1/admin/usuarios', Admin\Usuarios\ListarUsuariosHandler::class, $admin);
    $rota('POST', '/v1/admin/usuarios', Admin\Usuarios\CadastrarUsuarioHandler::class, $admin);
    $rota('DELETE', "/v1/admin/usuarios/$id", Admin\Usuarios\DesativarUsuarioHandler::class, $admin);
};
