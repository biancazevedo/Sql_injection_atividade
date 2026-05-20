# Sql_injection_atividade

## Devs: Bianca Azevedo Oliveira e Guilherme Santos

 Vulnerabilidades encontradas onde os dados do usuário eram jogados direto nas consultas ao banco, abrindo espaço para ataques de SQL Injection em login, busca, exclusão e até em consultas cegas.
 
 Substituímos tudo por consultas preparadas com prepare() e bind_param(), validei as entradas para garantir que IDs fossem só números e campos obrigatórios fossem checados, deixando a aplicação muito mais segura e protegida contra invasões.
