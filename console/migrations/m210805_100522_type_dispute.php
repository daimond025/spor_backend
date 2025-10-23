<?php

use yii\db\Migration;

/**
 * Class m210805_100522_type_dispute
 */
class m210805_100522_type_dispute extends Migration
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


        $this->createTable('{{%type_dispute}}', [
            'id' => $this->primaryKey(),
            // лайки/дизы/комменты и пр
            'name' => $this->string()->notNull(),
            // меньше (0) или больше (1) ил равно (2)
            'compare' => $this->smallInteger()->notNull(),

            // длительность
//            'duration' => $this->integer()->notNull(),
            // шаблон - теста
            'text' => $this->text()->notNull(),

            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);


        $type_disput = ['comment', 'view', 'like', 'dislike'];
        foreach ($type_disput as $type)
        {

            // шаблоны типы споров
            $this->insert('{{%type_dispute}}',[
                'name' => $type,
                // меньше
                'compare' => 0,
                'text' => "Will there be less than {count} {type} in {minute} ?",

                'created_at' => time(),
                'updated_at' => time(),
            ]);

                // шаблоны типы споров
            $this->insert('{{%type_dispute}}',[
                'name' => $type,
                // больше
                'compare' => 1,
                // длительность
                'text' => "Will there be more than {count} {type} in {minute} ?",

                'created_at' => time(),
                'updated_at' => time(),
            ]);

        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%type_dispute}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210805_100522_type_dispute cannot be reverted.\n";

        return false;
    }
    */
}
