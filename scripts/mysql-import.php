<?php

require __DIR__.'/mysql-backup.php';

exit(runMysqlBackup(export: false));
