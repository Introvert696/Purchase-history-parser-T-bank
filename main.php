<?php

include 'Operation.php';

use ScriptProject\Class\Operation;

const SPLIT = [5010, 6303];
const DATE_OPERATION_INDEX = 0;
const TIME_OPERATION_INDEX = 1;
const DATE_DEBITING_INDEX = 2;
const TIME_DEBITING_INDEX = 3;
const SUM_IN_VALUE_INDEX = 4;
const SUM_OPERATION_IN_CARD_INDEX = 5;
const DELIMITER_CHAR = '|';
const INPUT_FILE = 'test1.txt';
const OUT_FILE = 'OUTEXAMPLE.txt';

class Main
{
    public function main(): void
    {
        $rawRowData = file(INPUT_FILE);
        $separetedData = $this->separeRawData($rawRowData);
        $operationsList = $this->formateOperationArray($separetedData);
        $outData = $this->formatOutpudData($operationsList);
        file_put_contents(OUT_FILE, $outData);
    }

    private function formatOutpudData(array $operationList): string
    {
        $outData = '';

        foreach ($operationList as $operation) {
            if ($operation instanceof Operation) {
                $outData .= $operation->getDateOperation() . DELIMITER_CHAR
                    . $operation->getDateDebiting() . DELIMITER_CHAR
                    . $operation->getSumInValute() . DELIMITER_CHAR
                    . $operation->getSumOperationInCard() . DELIMITER_CHAR
                    . $operation->getOperationDescribe() . DELIMITER_CHAR
                    . $operation->getCardNumb() . PHP_EOL
                ;
            }
        }

        return $outData;
    }

    private function separeRawData(array $rawData): array
    {
        $temp = [];
        $sortedOperations = [];

        foreach ($rawData as $row) {
            array_push($temp, trim($row));
            $newArrayTrigger = in_array((int) $row, SPLIT);

            if (in_array((int) $row, SPLIT)) {
                $sortedOperations[] = $temp;
                $temp = [];
            }
        }

        return $sortedOperations;
    }

    private function formateOperationArray(array $separetedData): array
    {
        $operations = [];

        foreach ($separetedData as $rawOperations) {
            $tempOperation = new Operation();
            $tempOperation->setDateOperation(
                implode(
                    ' ',
                    array(
                        $rawOperations[DATE_OPERATION_INDEX],
                        $rawOperations[TIME_OPERATION_INDEX]
                    )
                )
            );
            $tempOperation->setDateDebiting(
                implode(
                    ' ',
                    array(
                        $rawOperations[DATE_DEBITING_INDEX],
                        $rawOperations[TIME_DEBITING_INDEX]
                    )
                )
            );
            $tempOperation->setSumInValute(
                $rawOperations[SUM_IN_VALUE_INDEX]
            );
            $tempOperation->setSumOperationInCard(
                $rawOperations[SUM_OPERATION_IN_CARD_INDEX]
            );
            $tempOperation->setOperationDescribe(
                $this->formateDescribeForOperation($rawOperations)
            );
            $tempOperation->setCardNumb($rawOperations[count($rawOperations) - 1]);

            $operations[] = $tempOperation;

        }

        return $operations;
    }

    private function formateDescribeForOperation(array $rawOperation): string
    {
        $startIndex = 6;
        $describe = '';

        for ($i = $startIndex; $i < count($rawOperation); $i++) {
            $describe .= ' ' . $rawOperation[$i];
        }

        return $describe;
    }
}

$main = new Main();
$main->main();