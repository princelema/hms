<?php
class PrescriptionController{
  private PrescriptionGateway $gateway;
  public function __construct(PrescriptionGateway $gateway){
    $this->gateway=$gateway;
  }
    public function processRequest(string $method,?string $lastUpdatedOn):void{
      if($lastUpdatedOn){
        $this->processResourceRequest($method,$lastUpdatedOn);
      }
      else{
        $this->processCollectionRequest($method);
      }
    }
    public function processResourceRequest($method,$lastUpdatedOn){
      
      
      // echo $lastUpdatedOn;
      switch($method){
        
        case 'GET':
          # code...
          echo json_encode($this->gateway->getPrescriptions($lastUpdatedOn));
          break;
      }
    }
    public function processCollectionRequest($method){
        switch($method){
            case 'GET':
                # code...
                echo json_encode($this->gateway->getAll());
                break;
        }
    }
}

























                    ######              #######
                  #       #           #         #
                #           #       #               #
              #              ########                  #
            #                                           #
            #                                           #
            #                                      hello world  #
            #                                      hello world  #
            #                  Godfrey E. Pallangyo                    hello world #
            #                                           #
             #                                         #
              #                                        #
               #                                     #
                #                                    #
                  #                                 #
                   #                             #
                     #                           #
                       #                        #
                         #                     #
                           #                   #
                            #                #
                              #            #
                                #         #
                                  ######
                  
                  