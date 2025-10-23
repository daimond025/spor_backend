<?php

use yii\db\Migration;

/**
 * Class m210722_145922_chanel_params
 */
class m210722_145922_chanel_params extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->addColumn('{{%chanel}}', 'title',
//            $this->string()->defaultValue('')->after('channel_name')
//        );
//        $this->addColumn('{{%chanel}}', 'description',
//            $this->string()->defaultValue('')->after('title')
//        );

        $this->addColumn('{{%chanel}}', 'thumbnails_default',
            $this->string()->defaultValue('')->after('channel_name')
        );

        $this->addColumn('{{%chanel}}', 'publish',
            $this->integer()->defaultValue(0)->after('last_video')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%chanel}}', 'title');
        $this->dropColumn('{{%chanel}}', 'description');
        $this->dropColumn('{{%chanel}}', 'thumbnails_default');
        $this->dropColumn('{{%chanel}}', 'publish');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210722_145922_chanel_params cannot be reverted.\n";

        return false;
    }
    */
}
