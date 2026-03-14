<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ZKLibrary {
    private $ip;
    private $port;
    private $sock;
    private $timeoutSec = 2;

    public $debug = false; // set true to see raw hex

    public function __construct($params = []) {
        $this->ip   = $params['ip'] ?? null;
        $this->port = $params['port'] ?? 4370;
        if (!$this->ip) throw new Exception("ZKLibrary: IP address is required");
    }

    public function connect(): bool {
        $this->sock = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if (!$this->sock) return false;
        socket_set_option($this->sock, SOL_SOCKET, SO_RCVTIMEO, ["sec"=>$this->timeoutSec,"usec"=>0]);
        return true;
    }

    public function disconnect(): void {
        if ($this->sock) socket_close($this->sock);
    }

    public function getAttendance(): array {
        if (!$this->sock) return [];

        // ATTLOG_RRQ command (0x0102) standard for X2008
        $command = pack('vvvv', 0x0102, 0, 0, 0);
        socket_sendto($this->sock, $command, strlen($command), 0, $this->ip, $this->port);

        $data = '';
        $buf = '';
        while(true){
            $from=''; $port=0;
            $bytes = @socket_recvfrom($this->sock, $buf, 8192, 0, $from, $port);
            if($bytes===false || $bytes===0) break;
            $data .= $buf;
            if($bytes < 8192) break;
        }

        if($this->debug){
            echo "Raw Data (Hex): ".bin2hex($data)."\n";
        }

        return $this->parseAttendance($data);
    }

    private function parseAttendance(string $raw): array {
        $logs=[];
        $len = strlen($raw);
        for($i=0;$i+12<=$len;$i+=12){
            $uid = unpack('V', substr($raw,$i,4))[1];
            $timestampRaw = unpack('V', substr($raw,$i+4,4))[1];
            $state = ord($raw[$i+8]);
            $timestamp = date('Y-m-d H:i:s',$timestampRaw);

            $logs[] = [
                'uid'=>$uid,
                'timestamp'=>$timestamp,
                'state'=>$state
            ];
        }
        return $logs;
    }
}
