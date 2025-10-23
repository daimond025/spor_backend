<?php

use yii\db\Migration;

/**
 * Class m211020_084005_hide_dispute_edit
 */
class m211020_084005_hide_dispute_edit extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropIndex('client_hide_dispute-channel_id', '{{%client_hide_dispute}}');
        $this->dropColumn('{{%client_hide_dispute}}', 'channel_id');

        $this->dropIndex('client_hide_dispute-video_id', '{{%client_hide_dispute}}');
        $this->dropColumn('{{%client_hide_dispute}}', 'video_id');
        $this->dropColumn('{{%client_hide_dispute}}', 'count');
        $this->dropColumn('{{%client_hide_dispute}}', 'category_id');

        $this->addColumn('{{%client_hide_dispute}}', 'dispute_id',
            $this->integer()->defaultValue(0)->after('client_email')
        );

        $this->createIndex(
            'client_hide_dispute-dispute_id',
            '{{%client_hide_dispute}}',
            'dispute_id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211020_084005_hide_dispute_edit cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211020_084005_hide_dispute_edit cannot be reverted.\n";

        return false;
    }
    */
}
