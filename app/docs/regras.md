1. **Levar sempre em consideração que eu não sei programar, eu só penso, quem escreve o codigo é o chat. Então sempre diga o que apagar colar e onde colar**
1. **Não é um projéto, é um sistema**
1. **Configuração**
    *config.php nunca possui credenciais*
    *Todas as variáveis sensíveis vivem no .env*
1. **Paths**
    *Nunca usar caminhos relativos frágeis.*
    *O bootstrap deve definir constantes globais:*
    *APP_PATH*8
    *PUBLIC_PATH*
    *STORAGE_PATH*
1. **Autoload Obrigatório (PSR-4 Simplificado)**
    *O sistema nunca utiliza require manual para classes.*
    *O carregamento de classes deve ser automático.*
    *Se precisar dar require em classe → a arquitetura está errada.*
1. **Não usar letras maiusculas nos nomes dos arquivos**
    



## Banco de Dados    
1. **O banco deve ser descartável**
    *O sistema precisa ser reconstruído apenas com o repositório + schema.sql.*
    *O projeto nunca pode existir em apenas um lugar.*
    *Deve conter: 1 cópia local, 1 cópia versionada, 1 cópia remota, 1 backup automático*
    
1. **É um sistema relacional** 

1. Adicionar: ```criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP``` em todas as tabelas.




## SEGURANÇA
1. **Camadas de deploy**
    *public = interface web*
    *app = backend da aplicação*
    *O navegadro so pode enxergar /public*




## CONSIDERAÇÕES FINAIS
1. Sempre criar regras no mesmo padrão que essas quando forem implementados funcionalidades novas




    Pedri para o chat sempre criar uma regra antes de implementar algo.