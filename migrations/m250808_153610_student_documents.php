<?php

use yii\db\Migration;

class m250808_153610_student_documents extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('student_documents', [
            'id' => $this->primaryKey(),
            'student_id' => $this->integer()->notNull(),
            'filename' => $this->string(255),
            'mime_type' => $this->string(100),
            'blob_data' => 'LONGBLOB',
            'uploaded_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250808_153610_student_documents cannot be reverted.\n";
        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250808_153610_student_documents cannot be reverted.\n";

        return false;
    }
    */
}
