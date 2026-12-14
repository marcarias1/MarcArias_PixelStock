<?php

function mysqlBackupPrompt(string $label, string $default = ''): string
{
    fwrite(STDOUT, $label.($default !== '' ? " [$default]" : '').': ');
    $line = fgets(STDIN);
    if ($line === false) {
        throw new RuntimeException('Entrada cancelada.');
    }

    $value = trim($line);
 
    return $value === '' ? $default : $value;
}

function runMysqlBackup(bool $export): int
{
    $directory = dirname(__DIR__).'/database/backups';
    $filename = 'pixelstock.sql';
    $dump = $directory.'/'.$filename;
    $temporary = null;
    $client = $export ? 'mysqldump' : 'mysql';

    try {
        if (!$export && !is_file($dump)) {
            throw new RuntimeException("No se encuentra el dump: $dump");
        }

        $host = mysqlBackupPrompt('Host MySQL', '127.0.0.1');
        $port = mysqlBackupPrompt('Puerto', '3306');
        $database = mysqlBackupPrompt('Nombre de la base de datos MySQL');
        if ($database === '') {
            throw new RuntimeException('Indica el nombre de la base de datos.');
        }

        $user = mysqlBackupPrompt('Usuario MySQL', 'root');
        if (!$export && strtolower(mysqlBackupPrompt("Se creará $host:$port/$database si no existe. Si ya existe, se pueden reemplazar tablas. ¿Continuar? (s/N)")) !== 's') {
            fwrite(STDOUT, "Importación cancelada.\n");

            return 0;
        }

        $command = [
            $client, '--no-defaults', '--protocol=TCP', "--host=$host", "--port=$port",
            "--user=$user", '--password', '--default-character-set=utf8mb4',
        ];

        if ($export) {
            if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
                throw new RuntimeException("No se pudo crear $directory");
            }
            $temporary = tempnam($directory, 'tmp');
            if ($temporary === false) {
                throw new RuntimeException('No se pudo crear el archivo temporal.');
            }
            array_push($command, '--single-transaction', '--no-tablespaces', "--result-file=$temporary", '--', $database);
        } else {
            // SOURCE keeps stdin attached to the console for the client's password prompt.
            $identifier = '`'.str_replace('`', '``', $database).'`';
            $command[] = "--execute=CREATE DATABASE IF NOT EXISTS $identifier CHARACTER SET utf8mb4;\nUSE $identifier;\nsource $filename";
        }

        $process = @proc_open($command, [STDIN, STDOUT, STDERR], $pipes, $directory);
        if (!is_resource($process) || proc_close($process) !== 0) {
            throw new RuntimeException("Falló $client. Comprueba que esté en el PATH y revisa el mensaje del cliente.");
        }

        if ($export && !rename($temporary, $dump)) {
            throw new RuntimeException("No se pudo guardar el dump en $dump");
        }

        fwrite(STDOUT, ($export ? 'Dump guardado: ' : 'Dump importado: ').$dump.PHP_EOL);

        return 0;
    } catch (RuntimeException $error) {
        fwrite(STDERR, $error->getMessage().PHP_EOL);

        return 1;
    } finally {
        if (is_string($temporary) && is_file($temporary)) {
            unlink($temporary);
        }
    }
}
