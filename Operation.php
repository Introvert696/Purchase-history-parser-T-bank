<?php

namespace ScriptProject\Class;

class Operation
{
    private ?string $dateOperation = null;

    private ?string $dateDebiting = null;

    private ?string $sumInValute = null;

    private ?string $sumOperationInCard = null;

    private ?string $operationDescribe = null;

    private ?string $cardNumb = null;

    public function getDateOperation(): ?string
    {
        return $this->dateOperation;
    }

    public function setDateOperation(string $dataOperation): void
    {
        $this->dateOperation = $dataOperation;
    }

    public function getDateDebiting(): ?string
    {
        return $this->dateDebiting;
    }

    public function setDateDebiting(string $dateDebiting): void
    {
        $this->dateDebiting = $dateDebiting;
    }

    public function getSumInValute(): ?string
    {
        return $this->sumInValute;
    }

    public function setSumInValute(string $sumInValute): void
    {
        $this->sumInValute = $sumInValute;
    }

    public function getSumOperationInCard(): ?string
    {
        return $this->sumOperationInCard;
    }

    public function setSumOperationInCard(string $sumOperationInCard): void
    {
        $this->sumOperationInCard = $sumOperationInCard;
    }

    public function getOperationDescribe(): ?string
    {
        return $this->operationDescribe;
    }

    public function setOperationDescribe(string $operationDescribe): void
    {
        $this->operationDescribe = $operationDescribe;
    }

    public function getCardNumb(): ?string
    {
        return $this->cardNumb;
    }

    public function setCardNumb(string $cardNumb): void
    {
        $this->cardNumb = $cardNumb;
    }
}