# Componentes do Blade
Componentes reutilizáveis, facilitando o desenvolvimento para a equipe.
Todos os componentes estão disponíveis em `resources/views/components` e podem ser utilizados usando a sintaxe `<x-nome-do-componente>`.

## Tabela <x-tabela>
Estilos padronizados, linhas "zebradas" e com o efeito hover.
Disponivel em: `resources/views/components/tabela.blade.php`

## Alerta (x-alerta)
Pode ser utilizado para apresentar mensagens de confirmação, erro ou aviso ao usuário.
Disponivel em: `resources/views/components/alerta.blade.php`

### Propriedades:
Propriedade: tipo
    Valores: sucesso, erro, aviso
    Padrão: sucesso

## Botão <x-botao>
Com este componente, você pode criar botões padronizados.

### Propriedades
Propriedade: variante
    valores: primario, secundario, perigo
    padrão: primario

Propriedade: type
    valores: button, submit, reset
    padraõ: button

### Características:
- Primário: azul, para ações principais.
- Secundário: cinza, para ações alternativas.
- Perigo: vermelho, para ações destrutivas.
- Aceita atributos HTML adicionais, como disabled.

## Badge <x-bagde>
Componente utilizado para identificar visualmente o status de livros, exemplares e empréstimos.

Disponivel em: `resources/views/components/badge.blade.php`

### Propriedades
Propriedade: status
    valores: disponivel, emprestado, atrasado
    padrão: disponivel

### Características:
- Verde para disponível.
- Azul para emprestado.
- Vermelho para atrasado.
- Formato arredondado e compacto.
- Status não reconhecidos recebem estilo cinza.

## Campo (<x-campo>)
Componente utilizado para padronizar os campos dos formulários, reunindo identificação, entrada de dados, texto de ajuda e mensagens automáticas de validação.

Disponivel em: `resources/views/components/campo.blade.php`

### Propriedades Obrigatórias
Propriedade: label
    - Texto de identificação do campo

Propriedade: name
    - Nome do campo e referência para validação

### Propriedades Opcionais
Propriedade: type
    - Tipo do input HTML

Propriedade: ajuda
    - Texto auxiliar abaixo do campo

#### Validação automática:

O componente utiliza a diretiva @error do Blade para verificar se existe uma mensagem de erro associada ao campo.

### Características:
- Label associado ao input.
- Suporte a diferentes tipos de entrada.
- Texto de ajuda opcional.
- Exibição automática de erros de validação.
- Aceita atributos HTML adicionais.

## Observações gerais
- Todos os componentes são anônimos e utilizam o sistema de componentes do Blade.
- Os estilos são definidos com Tailwind CSS.
- As propriedades podem ser personalizadas conforme as opções documentadas.
- O conteúdo entre as tags dos componentes é recebido através de $slot.
- Os componentes devem ser reutilizados nas páginas do sistema para manter a consistência visual.