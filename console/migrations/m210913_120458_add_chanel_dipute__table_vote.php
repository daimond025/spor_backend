<?php

use yii\db\Migration;

/**
 * Class m210913_120458_add_chanel_dipute__table_vote
 */
class m210913_120458_add_chanel_dipute__table_vote extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%dispute}}', 'channel_id',
            $this->string()->defaultValue('')->notNull()->after('id'));

        $this->createIndex(
            'channel-channel_id',
            '{{%chanel}}',
            'channel_id'
        );

        $this->createIndex(
            'dispute-chanel_id',
            '{{%dispute}}',
            'channel_id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210913_120458_add_chanel_dipute__table_vote cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210913_120458_add_chanel_dipute__table_vote cannot be reverted.\n";

        return false;
    }
    */
}
