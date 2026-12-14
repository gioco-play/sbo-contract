<?php
declare(strict_types=1);
namespace GiocoPlus\SBO\Contract;
/**
 * 交易
 */
interface SBOServiceInterface {

    /**
     * 遊戲啟動
     *
     * @param string $op_code
     * @param string $account
     * @param string $game_code
     * @param string $language
     * @param string $odd_type
     * @return mixed
     */
    function gameLaunch(string $op_code, string $account, string $game_code, string $language, string $odd_type);

    /**
     * 遊戲詳情
     * @param string $op_code
     * @param string $account
     * @param string $bet_id
     * @return mixed
     */
    function gameDetail(string $op_code, string $account, string $bet_id);

    /**
     * 抓取遊戲紀錄
     *
     * @param string $op_code
     * @param integer $past_minutes
     * @param string $cache_key
     * @return mixed
     */
    function betLogGrabber(string $op_code, int $past_minutes, string $cache_key);

    /**
     * 全營商 抓取遊戲紀錄
     *
     * @param integer $past_minutes
     * @return mixed
     */
    function betLogGrabberAll(int $past_minutes);

    /**
     * 營商帳號轉換為遊戲商帳號
     * @param string $op_code
     * @param array $vendor
     * @param string $member_code
     * @return mixed
     */
    function accountToVendor(string $op_code, array $vendor, string $member_code);

    /**
     * 遊戲商帳號轉換為營商帳號
     * @param string $op_code
     * @param array $vendor
     * @param string $vendor_account
     * @return mixed
     */
    function accountToOperator(string $op_code, array $vendor, string $vendor_account);

    /**
     * 建立代理（後台小工具 api_url: createAgent）
     *
     * @param array $params operator_code
     * @return mixed
     */
    function createAgent(array $params);

    /**
     * 重送注單（後台小工具 api_url: resendOrder）
     *
     * @param array $params operator_code, txn_id（多筆以逗號分隔）
     * @return mixed
     */
    function resendOrder(array $params);

    /**
     * 登出會員（後台小工具 api_url: logout）
     *
     * @param array $params operator_code, player_name
     * @return mixed
     */
    function logout(array $params);

    /**
     * 依修改時間補單（後台小工具 api_url: getSettlementByDate）
     *
     * @param array $params start_time, end_time
     * @return mixed
     */
    function getSettlementByDate(array $params);
}
