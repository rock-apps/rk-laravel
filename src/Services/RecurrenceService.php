<?php

namespace Rockapps\RkLaravel\Services;

class RecurrenceService
{

// criar uma interface onde os models que extendem precisar implementar algumas funções indicando os campos de data e os campos que serão replicados nos próximos componentes?
// criar um model de RecurrenceConfig com morph indicando o model que será replicado
// criar um menu de recorrência para selecionar o objeto template a ser replicado e as configurações de recorrencia
// criar o CLI que vai verificar se é para replicar e replicar o objeto
// esse service pode gerar varios objetos sem ID só para fazer previsão de caixa ou invejar eventos no calendario - esses eventos podem ter o ID do objeto pai

// onCreateRecurrente - precisaremos alterar o status de atividades que tiverem encerradas e transaction conciliada. Criar função beforeDuplicate para ajusta campos!
}
