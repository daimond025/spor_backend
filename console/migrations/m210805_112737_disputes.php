<?php

use yii\db\Migration;

/**
 * Class m210805_112737_disputes
 */
class m210805_112737_disputes extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%status}}', [
            'id' => $this->primaryKey(),
            // типы
            'status_id' => $this->integer()->notNull(),
            'status_name' => $this->string(),
            // время создания и обновления
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            'id-status-status_id',
            '{{%status}}',
            'status_id'
        );

        $this->createTable('{{%dispute}}', [
            'id' => $this->primaryKey(),
            // типы
            'type_id' => $this->integer()->notNull(),
            // статус опроса
            'status_id' => $this->integer()->notNull(),

            // количетство
            'count' => $this->integer()->defaultValue(0),
            // длительность
            'duration' => $this->integer()->notNull(),


            // время создания и обновления
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex(
            'id-dispute-type_id',
            '{{%dispute}}',
            'type_id'
        );
        $this->createIndex(
            'id-dispute-status_id',
            '{{%dispute}}',
            'status_id'
        );

        $this->addForeignKey(
            'fk-dispute-type_id',
            '{{%dispute}}',
            'type_id',
            '{{%type_dispute}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-dispute-status_id',
            '{{%dispute}}',
            'status_id',
            '{{%status}}',
            'status_id',
            'CASCADE'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210805_112737_disputes cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210805_112737_disputes cannot be reverted.\n";

        return false;
    }
    */
}
