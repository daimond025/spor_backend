<?php

use yii\db\Migration;

/**
 * Class m210803_111815_video_config
 */
class m210803_111815_video_config extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%video}}', 'count');

        $this->addColumn('{{%video}}', 'comment',
            $this->integer()->defaultValue(0)->after('title')
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%chanel}}', 'count',
            $this->integer()->defaultValue(0)->after('title')
        );

        $this->dropColumn('{{%video}}', 'comment');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210803_111815_video_config cannot be reverted.\n";

        return false;
    }
    */
}
