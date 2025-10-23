<?php

use yii\db\Migration;

/**
 * Class m211122_112849_client__tokenEmail__forbidEmail
 */
class m211122_112849_client__tokenEmail__forbidEmail extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // токен для отписки рассылкт email
        $this->addColumn('{{%client_disputes}}', 'token_mail',
            $this->string(300)->defaultValue('')->after('token_push')
        );

        // разрешенеи на отправку email
        $this->addColumn('{{%client_disputes}}', 'send_email',
            $this->integer()->defaultValue(1)->after('token_push')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211122_112849_client__tokenEmail__forbidEmail cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211122_112849_client__tokenEmail__forbidEmail cannot be reverted.\n";

        return false;
    }
    */
}
