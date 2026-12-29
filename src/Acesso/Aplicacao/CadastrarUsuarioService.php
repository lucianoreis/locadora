<?php

declare(strict_types=1);

namespace Locadora\Acesso\Aplicacao;

use Locadora\Acesso\Aplicacao\DTO\UsuarioDTO;
use Locadora\Acesso\Dominio\Perfil;
use Locadora\Acesso\Dominio\Usuario;
use Locadora\Acesso\Dominio\UsuarioRepository;
use Locadora\Compartilhado\Aplicacao\Transacao;
use Locadora\Compartilhado\Dominio\Conflito;
use Locadora\Compartilhado\Dominio\RegraViolada;

final readonly class CadastrarUsuarioService
{
    public function __construct(private Transacao $transacao, private UsuarioRepository $usuarios)
    {
    }

    public function executar(UsuarioDTO $dados): Usuario
    {
        return $this->transacao->executar(function () use ($dados) {
            if ($this->usuarios->porEmail($dados->email) !== null) {
                throw new Conflito('email_ja_cadastrado', 'Já existe um usuário com este e-mail.');
            }
            $perfil = Perfil::tryFrom($dados->perfil) ?? throw new RegraViolada('perfil_invalido', 'Perfil desconhecido.');
            $usuario = Usuario::daEquipe($dados->nome, $dados->email, $dados->senha, $perfil);
            $this->usuarios->adicionar($usuario);

            return $usuario;
        });
    }
}
