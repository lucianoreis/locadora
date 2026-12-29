# Locadora

Modelo conceitual de uma locadora de veículos: DDD prático em PHP 8.3, com Mezzio, Doctrine ORM mapeado em XML e API REST.

> **Projeto conceitual.** O código existe para mostrar e discutir o desenho. As regras do domínio têm testes, mas a aplicação nunca foi executada contra um banco de dados, e não há migrations.

## Contextos

| Contexto | Responsabilidade | Agregados |
|---|---|---|
| **Locacao** (núcleo) | Reserva, retirada, devolução e cobrança | `Locacao`, `Adicional` |
| **Frota** | Veículos, situação e tarifas | `Veiculo`, `Categoria` |
| **Clientes** | Cadastro, CNH e bloqueio | `Cliente` |
| **Acesso** | Login, tokens e perfis | `Usuario`, `TokenDeAcesso` |

`Compartilhado` tem as peças genéricas (`Dinheiro`, `Periodo`, `AgregadoRaiz`) e `Api` é a entrada HTTP.

## Camadas

```
Api   → Aplicacao → Dominio
Infra → Aplicacao e Dominio (implementa as interfaces)
```

- **Dominio:** regras. Não conhece HTTP nem banco; do Doctrine, usa só `Collection`.
- **Aplicacao:** um caso de uso por classe, com sufixo `Service` e um método `executar()`. Coordena, mas não decide. Entradas em `DTO/`, interfaces de leitura em `Consulta/`.
- **Infra:** repositórios, consultas SQL e mapeamento XML.
- **Api:** filtro valida o formato, handler chama o service, saída monta o JSON. Nas telas de detalhe, o handler lê direto pela interface do repositório.

O `ConfigProvider` de cada contexto é o único lugar fora de `Infra` que a conhece, para ligar interface e implementação.

## Ciclo de vida da locação

```
reservada ── retirar ───> em_andamento ── devolver ──> encerrada
    ├── cancelar ───────> cancelada
    └── não veio ───────> nao_compareceu
```

## Regras

1. O cliente reserva uma **categoria**; o carro é definido na retirada.
2. Só há reserva se o pico de locações simultâneas no período for menor que a frota em operação (`Ocupacao`).
3. O condutor precisa ter 21 anos, CNH de automóvel válida até a devolução e cadastro sem bloqueio. Isso é conferido na reserva e de novo na retirada.
4. A tarifa é copiada na reserva (`TarifaContratada`); reajustes não mudam contratos feitos.
5. A devolução pode somar atraso, km excedente, combustível e avarias (`PoliticaDeCobranca`).
6. Cancelar a menos de 48h ou não comparecer custa uma diária.
7. Um veículo nunca está em duas locações em andamento (índice único parcial no banco).

Tolerância, multa e combustível ficam em `config/autoload/cobranca.global.php`. **Os valores são exemplos.**

## Decisões

| Decisão | Motivo |
|---|---|
| Agregados se referenciam só por id | Contextos sem associações Doctrine entre si; as chaves estrangeiras são declaradas em `ChavesEstrangeiras` |
| Retirada e devolução alteram `Locacao` e `Veiculo` na mesma transação | Concessão ao DDD estrito: em um monolito, é mais simples e seguro que consistência eventual |
| A reserva trava a `Categoria` | Duas pessoas não levam a última vaga |
| Eventos gravados na mesma transação | Histórico confiável e base para um outbox |
| Dinheiro em centavos inteiros | Sem erro de arredondamento |
| Objetos de valor mapeados não são `readonly` | O Doctrine precisa reescrevê-los ao recarregar com lock; são imutáveis por não terem setters |
| Token opaco, guardado como hash | Pode ser revogado na hora |

## Em aberto

- **Filiais:** o modelo considera uma loja. Com várias, a disponibilidade passa a ser por categoria e loja.
- **Pessoa jurídica:** exigiria separar `Cliente` (paga) de `Condutor` (dirige).
- **Carro que vai para a oficina com a categoria lotada:** hoje pode sobrar reserva sem carro. Falta decidir entre bloquear, alertar ou oferecer upgrade.
- **Pagamento:** é só registro. Com gateway e conciliação, vira um contexto próprio.

## API

Erros seguem a RFC 7807, com um `codigo` estável. Valores em centavos, datas em ISO 8601.

| Método | Caminho | Quem |
|---|---|---|
| POST | `/v1/tokens` | público |
| POST | `/v1/conta` | público |
| GET | `/v1/categorias` | público |
| GET | `/v1/adicionais` | público |
| GET | `/v1/disponibilidade` | público |
| DELETE | `/v1/tokens/atual` | autenticado |
| PUT | `/v1/conta/senha` | autenticado |
| GET | `/v1/conta` | cliente |
| PUT | `/v1/conta` | cliente |
| GET | `/v1/locacoes` | cliente |
| POST | `/v1/locacoes` | cliente |
| GET | `/v1/locacoes/{id}` | cliente |
| POST | `/v1/locacoes/{id}/cancelamento` | cliente |
| GET | `/v1/admin/painel` | operador, admin |
| GET | `/v1/admin/locacoes` | operador, admin |
| POST | `/v1/admin/locacoes` | operador, admin |
| GET | `/v1/admin/locacoes/{id}` | operador, admin |
| POST | `/v1/admin/locacoes/{id}/retirada` | operador, admin |
| POST | `/v1/admin/locacoes/{id}/devolucao` | operador, admin |
| POST | `/v1/admin/locacoes/{id}/cancelamento` | operador, admin |
| POST | `/v1/admin/locacoes/{id}/nao-comparecimento` | operador, admin |
| POST | `/v1/admin/locacoes/{id}/pagamentos` | operador, admin |
| POST | `/v1/admin/locacoes/{id}/reembolsos` | operador, admin |
| GET | `/v1/admin/clientes` | operador, admin |
| POST | `/v1/admin/clientes` | operador, admin |
| GET | `/v1/admin/clientes/{id}` | operador, admin |
| PUT | `/v1/admin/clientes/{id}` | operador, admin |
| PUT | `/v1/admin/clientes/{id}/bloqueio` | operador, admin |
| DELETE | `/v1/admin/clientes/{id}/bloqueio` | operador, admin |
| GET | `/v1/admin/veiculos` | operador, admin |
| POST | `/v1/admin/veiculos` | admin |
| GET | `/v1/admin/veiculos/{id}` | operador, admin |
| PUT | `/v1/admin/veiculos/{id}` | admin |
| PUT | `/v1/admin/veiculos/{id}/manutencao` | operador, admin |
| DELETE | `/v1/admin/veiculos/{id}/manutencao` | operador, admin |
| POST | `/v1/admin/veiculos/{id}/baixa` | admin |
| GET | `/v1/admin/categorias` | operador, admin |
| POST | `/v1/admin/categorias` | admin |
| PUT | `/v1/admin/categorias/{id}` | admin |
| GET | `/v1/admin/adicionais` | operador, admin |
| POST | `/v1/admin/adicionais` | admin |
| PUT | `/v1/admin/adicionais/{id}` | admin |
| GET | `/v1/admin/usuarios` | admin |
| POST | `/v1/admin/usuarios` | admin |
| DELETE | `/v1/admin/usuarios/{id}` | admin |

## Testes

```
composer install
composer test
```

## Estrutura

```
locadora/
├── config/
│   ├── autoload/
│   │   ├── cobranca.global.php
│   │   ├── dependencias.global.php
│   │   ├── doctrine.global.php
│   │   └── local.php.dist
│   ├── config.php
│   ├── container.php
│   ├── pipeline.php
│   └── routes.php
├── public/
│   └── index.php
├── src/
│   ├── Acesso/
│   │   ├── Aplicacao/
│   │   │   ├── Consulta/
│   │   │   │   └── ConsultaDeUsuarios.php
│   │   │   ├── DTO/
│   │   │   │   ├── ContaDeClienteDTO.php
│   │   │   │   ├── TokenEmitidoDTO.php
│   │   │   │   ├── UsuarioAutenticadoDTO.php
│   │   │   │   └── UsuarioDTO.php
│   │   │   ├── AlterarSenhaService.php
│   │   │   ├── AutenticarTokenService.php
│   │   │   ├── CadastrarUsuarioService.php
│   │   │   ├── CriarContaDeClienteService.php
│   │   │   ├── DesativarUsuarioService.php
│   │   │   ├── EmitirTokenService.php
│   │   │   └── RevogarTokenService.php
│   │   ├── Dominio/
│   │   │   ├── MuitasTentativas.php
│   │   │   ├── NaoAutenticado.php
│   │   │   ├── Perfil.php
│   │   │   ├── TokenDeAcesso.php
│   │   │   ├── TokenDeAcessoRepository.php
│   │   │   ├── Usuario.php
│   │   │   └── UsuarioRepository.php
│   │   ├── Infra/
│   │   │   └── Doctrine/
│   │   │       ├── Consulta/
│   │   │       │   └── ConsultaDeUsuariosDoctrine.php
│   │   │       ├── Mapeamento/
│   │   │       │   ├── TokenDeAcesso.orm.xml
│   │   │       │   └── Usuario.orm.xml
│   │   │       └── Repositorio/
│   │   │           ├── TokenDeAcessoRepositoryDoctrine.php
│   │   │           └── UsuarioRepositoryDoctrine.php
│   │   └── ConfigProvider.php
│   ├── Api/
│   │   ├── Entrada/
│   │   │   ├── AdicionalEscolhidoFiltro.php
│   │   │   ├── AdicionalFiltro.php
│   │   │   ├── AtualizacaoClienteFiltro.php
│   │   │   ├── AvariaFiltro.php
│   │   │   ├── BloqueioFiltro.php
│   │   │   ├── CancelamentoFiltro.php
│   │   │   ├── CategoriaFiltro.php
│   │   │   ├── ClienteFiltro.php
│   │   │   ├── ContaFiltro.php
│   │   │   ├── CredenciaisFiltro.php
│   │   │   ├── DevolucaoFiltro.php
│   │   │   ├── DisponibilidadeFiltro.php
│   │   │   ├── EntradaInvalida.php
│   │   │   ├── Filtro.php
│   │   │   ├── PagamentoFiltro.php
│   │   │   ├── Parametros.php
│   │   │   ├── ReservaDeBalcaoFiltro.php
│   │   │   ├── ReservaFiltro.php
│   │   │   ├── RetiradaFiltro.php
│   │   │   ├── SenhaFiltro.php
│   │   │   ├── UsuarioFiltro.php
│   │   │   └── VeiculoFiltro.php
│   │   ├── Handler/
│   │   │   ├── Admin/
│   │   │   │   ├── Adicionais/
│   │   │   │   │   ├── AtualizarAdicionalHandler.php
│   │   │   │   │   ├── CadastrarAdicionalHandler.php
│   │   │   │   │   └── ListarAdicionaisHandler.php
│   │   │   │   ├── Categorias/
│   │   │   │   │   ├── AtualizarCategoriaHandler.php
│   │   │   │   │   ├── CadastrarCategoriaHandler.php
│   │   │   │   │   └── ListarCategoriasHandler.php
│   │   │   │   ├── Clientes/
│   │   │   │   │   ├── AtualizarClienteHandler.php
│   │   │   │   │   ├── BloquearClienteHandler.php
│   │   │   │   │   ├── CadastrarClienteHandler.php
│   │   │   │   │   ├── DesbloquearClienteHandler.php
│   │   │   │   │   ├── DetalharClienteHandler.php
│   │   │   │   │   └── ListarClientesHandler.php
│   │   │   │   ├── Locacoes/
│   │   │   │   │   ├── CancelarLocacaoHandler.php
│   │   │   │   │   ├── DetalharLocacaoHandler.php
│   │   │   │   │   ├── DevolverVeiculoHandler.php
│   │   │   │   │   ├── ListarLocacoesHandler.php
│   │   │   │   │   ├── RegistrarNaoComparecimentoHandler.php
│   │   │   │   │   ├── RegistrarPagamentoHandler.php
│   │   │   │   │   ├── RegistrarReembolsoHandler.php
│   │   │   │   │   ├── ReservarLocacaoHandler.php
│   │   │   │   │   └── RetirarVeiculoHandler.php
│   │   │   │   ├── Painel/
│   │   │   │   │   └── ResumoHandler.php
│   │   │   │   ├── Usuarios/
│   │   │   │   │   ├── CadastrarUsuarioHandler.php
│   │   │   │   │   ├── DesativarUsuarioHandler.php
│   │   │   │   │   └── ListarUsuariosHandler.php
│   │   │   │   └── Veiculos/
│   │   │   │       ├── AtualizarVeiculoHandler.php
│   │   │   │       ├── BaixarVeiculoHandler.php
│   │   │   │       ├── CadastrarVeiculoHandler.php
│   │   │   │       ├── DetalharVeiculoHandler.php
│   │   │   │       ├── EnviarVeiculoParaManutencaoHandler.php
│   │   │   │       ├── LiberarVeiculoDaManutencaoHandler.php
│   │   │   │       └── ListarVeiculosHandler.php
│   │   │   ├── Autenticacao/
│   │   │   │   ├── EmitirTokenHandler.php
│   │   │   │   └── RevogarTokenHandler.php
│   │   │   ├── Catalogo/
│   │   │   │   ├── ConsultarDisponibilidadeHandler.php
│   │   │   │   ├── ListarAdicionaisHandler.php
│   │   │   │   └── ListarCategoriasHandler.php
│   │   │   ├── Conta/
│   │   │   │   ├── AlterarSenhaHandler.php
│   │   │   │   ├── AtualizarContaHandler.php
│   │   │   │   ├── CriarContaHandler.php
│   │   │   │   └── DetalharContaHandler.php
│   │   │   └── Locacoes/
│   │   │       ├── CancelarLocacaoHandler.php
│   │   │       ├── DetalharLocacaoHandler.php
│   │   │       ├── ListarLocacoesHandler.php
│   │   │       └── ReservarLocacaoHandler.php
│   │   ├── Middleware/
│   │   │   ├── AutenticacaoPorTokenMiddleware.php
│   │   │   ├── ErroDeDominioMiddleware.php
│   │   │   ├── ExigirPerfilMiddleware.php
│   │   │   └── UsuarioDaRequisicao.php
│   │   ├── Saida/
│   │   │   ├── AdicionalSaida.php
│   │   │   ├── CategoriaSaida.php
│   │   │   ├── ClienteSaida.php
│   │   │   ├── DisponibilidadeSaida.php
│   │   │   ├── Json.php
│   │   │   ├── LocacaoSaida.php
│   │   │   ├── UsuarioSaida.php
│   │   │   └── VeiculoSaida.php
│   │   └── ConfigProvider.php
│   ├── Clientes/
│   │   ├── Aplicacao/
│   │   │   ├── Consulta/
│   │   │   │   └── ConsultaDeClientes.php
│   │   │   ├── DTO/
│   │   │   │   ├── AtualizacaoClienteDTO.php
│   │   │   │   └── ClienteDTO.php
│   │   │   ├── AtualizarClienteService.php
│   │   │   ├── BloquearClienteService.php
│   │   │   ├── CadastrarClienteService.php
│   │   │   ├── ClienteMapper.php
│   │   │   └── DesbloquearClienteService.php
│   │   ├── Dominio/
│   │   │   ├── Cliente.php
│   │   │   ├── ClienteRepository.php
│   │   │   ├── Cnh.php
│   │   │   └── Cpf.php
│   │   ├── Infra/
│   │   │   └── Doctrine/
│   │   │       ├── Consulta/
│   │   │       │   └── ConsultaDeClientesDoctrine.php
│   │   │       ├── Mapeamento/
│   │   │       │   ├── Cliente.orm.xml
│   │   │       │   ├── Cnh.orm.xml
│   │   │       │   └── Cpf.orm.xml
│   │   │       └── Repositorio/
│   │   │           └── ClienteRepositoryDoctrine.php
│   │   └── ConfigProvider.php
│   ├── Compartilhado/
│   │   ├── Aplicacao/
│   │   │   ├── AutorAtual.php
│   │   │   ├── Pagina.php
│   │   │   ├── Paginacao.php
│   │   │   └── Transacao.php
│   │   ├── Dominio/
│   │   │   ├── AgregadoRaiz.php
│   │   │   ├── Conflito.php
│   │   │   ├── Dinheiro.php
│   │   │   ├── ErroDeDominio.php
│   │   │   ├── EventoDeDominio.php
│   │   │   ├── Identificador.php
│   │   │   ├── NaoEncontrado.php
│   │   │   ├── Periodo.php
│   │   │   └── RegraViolada.php
│   │   ├── Infra/
│   │   │   ├── Doctrine/
│   │   │   │   ├── Mapeamento/
│   │   │   │   │   ├── Dominio/
│   │   │   │   │   │   ├── Dinheiro.orm.xml
│   │   │   │   │   │   └── Periodo.orm.xml
│   │   │   │   │   └── Infra/
│   │   │   │   │       └── EventoRegistrado.orm.xml
│   │   │   │   ├── ChavesEstrangeiras.php
│   │   │   │   ├── Data.php
│   │   │   │   ├── EventoRegistrado.php
│   │   │   │   └── TransacaoDoctrine.php
│   │   │   └── RelogioDoSistema.php
│   │   └── ConfigProvider.php
│   ├── Frota/
│   │   ├── Aplicacao/
│   │   │   ├── Consulta/
│   │   │   │   └── ConsultaDeFrota.php
│   │   │   ├── DTO/
│   │   │   │   ├── CategoriaDTO.php
│   │   │   │   └── VeiculoDTO.php
│   │   │   ├── AtualizarCategoriaService.php
│   │   │   ├── AtualizarVeiculoService.php
│   │   │   ├── BaixarVeiculoService.php
│   │   │   ├── CadastrarCategoriaService.php
│   │   │   ├── CadastrarVeiculoService.php
│   │   │   ├── EnviarVeiculoParaManutencaoService.php
│   │   │   ├── LiberarVeiculoDaManutencaoService.php
│   │   │   └── TarifaMapper.php
│   │   ├── Dominio/
│   │   │   ├── Categoria.php
│   │   │   ├── CategoriaRepository.php
│   │   │   ├── Placa.php
│   │   │   ├── StatusVeiculo.php
│   │   │   ├── Tarifa.php
│   │   │   ├── Veiculo.php
│   │   │   └── VeiculoRepository.php
│   │   ├── Infra/
│   │   │   └── Doctrine/
│   │   │       ├── Consulta/
│   │   │       │   └── ConsultaDeFrotaDoctrine.php
│   │   │       ├── Mapeamento/
│   │   │       │   ├── Categoria.orm.xml
│   │   │       │   ├── Placa.orm.xml
│   │   │       │   ├── Tarifa.orm.xml
│   │   │       │   └── Veiculo.orm.xml
│   │   │       └── Repositorio/
│   │   │           ├── CategoriaRepositoryDoctrine.php
│   │   │           └── VeiculoRepositoryDoctrine.php
│   │   └── ConfigProvider.php
│   └── Locacao/
│       ├── Aplicacao/
│       │   ├── Consulta/
│       │   │   ├── ConsultaDeLocacoes.php
│       │   │   └── ConsultaDoPainel.php
│       │   ├── DTO/
│       │   │   ├── AdicionalDTO.php
│       │   │   ├── AdicionalEscolhidoDTO.php
│       │   │   ├── AvariaDTO.php
│       │   │   ├── DevolucaoDTO.php
│       │   │   ├── DisponibilidadeDTO.php
│       │   │   ├── PagamentoDTO.php
│       │   │   ├── ReservaDTO.php
│       │   │   └── RetiradaDTO.php
│       │   ├── AtualizarAdicionalService.php
│       │   ├── CadastrarAdicionalService.php
│       │   ├── CancelarLocacaoService.php
│       │   ├── ConsultarDisponibilidadeService.php
│       │   ├── DevolverVeiculoService.php
│       │   ├── RegistrarNaoComparecimentoService.php
│       │   ├── RegistrarPagamentoService.php
│       │   ├── RegistrarReembolsoService.php
│       │   ├── ReservarLocacaoService.php
│       │   ├── RetirarVeiculoService.php
│       │   └── TarifaContratadaMapper.php
│       ├── Dominio/
│       │   ├── Evento/
│       │   │   ├── LocacaoCancelada.php
│       │   │   ├── LocacaoReservada.php
│       │   │   ├── NaoComparecimentoRegistrado.php
│       │   │   ├── PagamentoRegistrado.php
│       │   │   ├── VeiculoDevolvido.php
│       │   │   └── VeiculoRetirado.php
│       │   ├── Adicional.php
│       │   ├── AdicionalEscolhido.php
│       │   ├── AdicionalRepository.php
│       │   ├── Avaria.php
│       │   ├── Cobranca.php
│       │   ├── FormaDePagamento.php
│       │   ├── ItemDaFatura.php
│       │   ├── Locacao.php
│       │   ├── LocacaoRepository.php
│       │   ├── Ocupacao.php
│       │   ├── Pagamento.php
│       │   ├── PoliticaDeCobranca.php
│       │   ├── StatusLocacao.php
│       │   ├── TarifaContratada.php
│       │   ├── TipoItem.php
│       │   ├── TipoVistoria.php
│       │   └── Vistoria.php
│       ├── Infra/
│       │   ├── Doctrine/
│       │   │   ├── Consulta/
│       │   │   │   ├── ConsultaDeLocacoesDoctrine.php
│       │   │   │   └── ConsultaDoPainelDoctrine.php
│       │   │   ├── Mapeamento/
│       │   │   │   ├── Adicional.orm.xml
│       │   │   │   ├── ItemDaFatura.orm.xml
│       │   │   │   ├── Locacao.orm.xml
│       │   │   │   ├── Pagamento.orm.xml
│       │   │   │   ├── TarifaContratada.orm.xml
│       │   │   │   └── Vistoria.orm.xml
│       │   │   └── Repositorio/
│       │   │       ├── AdicionalRepositoryDoctrine.php
│       │   │       └── LocacaoRepositoryDoctrine.php
│       │   └── Factory/
│       │       └── PoliticaDeCobrancaFactory.php
│       └── ConfigProvider.php
├── tests/
│   ├── Api/
│   │   └── FiltroTest.php
│   └── Dominio/
│       ├── ClienteTest.php
│       ├── LocacaoTest.php
│       ├── OcupacaoTest.php
│       ├── PeriodoTest.php
│       └── VeiculoTest.php
├── .gitignore
├── composer.json
├── phpunit.xml.dist
└── README.md
```
